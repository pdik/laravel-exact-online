<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Query;

use Closure;
use Illuminate\Support\Collection;
use Illuminate\Support\Enumerable;
use Illuminate\Support\LazyCollection;
use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\Entities\EntityMap;
use Pdik\ExactOnline\Exceptions\InvalidQueryException;
use Pdik\ExactOnline\Http\ExactClient;
use Pdik\ExactOnline\Support\Cast;

/**
 * Fluent OData queries and writes for one endpoint. Mistakes that Exact would answer with an error are
 * caught first, because every error counts towards a limit that blocks the app.
 *
 * @template TEntity of Entity
 */
final class Builder
{
    private const array OPERATORS = [
        '=' => 'eq', '==' => 'eq', '!=' => 'ne', '<>' => 'ne', '>' => 'gt', '>=' => 'ge', '<' => 'lt', '<=' => 'le',
        'eq' => 'eq', 'ne' => 'ne', 'gt' => 'gt', 'ge' => 'ge', 'lt' => 'lt', 'le' => 'le',
    ];

    /** @var list<string> */
    private array $select = [];

    /** @var list<string> */
    private array $expand = [];

    /** @var list<array{string, string}> Boolean operator and expression. */
    private array $filters = [];

    /** @var list<string> */
    private array $orders = [];

    /** @var array<string, string> */
    private array $parameters = [];

    /** @var array<string, string> */
    private array $headers = [];

    private ?int $limit = null;

    /**
     * @param  class-string<TEntity>  $entity
     */
    public function __construct(
        private readonly ExactClient $client,
        private readonly string $entity,
        private readonly EntityMap $map,
    ) {}

    /**
     * Read only these properties. Do this whenever you can: it is by far the cheapest optimisation.
     *
     * @param  string|list<string>  $properties
     * @return $this
     */
    public function select(string|array $properties, string ...$more): self
    {
        foreach ([...(array) $properties, ...$more] as $property) {
            isset($this->entity::RELATIONS[$property]) || $this->type($property);
            in_array($property, $this->select, true) || $this->select[] = $property;
        }

        return $this;
    }

    /**
     * Load related rows, such as invoice lines, along with the record.
     *
     * @return $this
     */
    public function with(string ...$relations): self
    {
        foreach ($relations as $relation) {
            isset($this->entity::RELATIONS[$relation]) || throw new InvalidQueryException("There is no relation [{$relation}] on {$this->path()}.");
            in_array($relation, $this->expand, true) || $this->expand[] = $relation;
        }

        return $this;
    }

    /**
     * where('Name', 'Acme'), where('Modified', '>=', $date), where(['Status' => 'C']) or where(fn ($query) => ...) for a group.
     *
     * @param  string|array<string, mixed>|Closure(self<TEntity>): mixed  $property
     * @return $this
     */
    public function where(string|array|Closure $property, mixed $operator = null, mixed $value = null, string $boolean = 'and'): self
    {
        if ($property instanceof Closure) {
            $group = new self($this->client, $this->entity, $this->map);
            $property($group);

            return $group->filters === [] ? $this : $this->addFilter('('.$group->filterExpression().')', $boolean);
        }

        if (is_array($property)) {
            foreach ($property as $name => $expected) {
                $this->where($name, '=', $expected, $boolean);
            }

            return $this;
        }

        if (func_num_args() === 2) {
            [$operator, $value] = ['=', $operator];
        }

        $symbol = self::OPERATORS[is_string($operator) ? strtolower($operator) : ''] ?? throw new InvalidQueryException('Unknown filter operator.');

        return $this->addFilter("{$property} {$symbol} ".$this->literal($property, $value), $boolean);
    }

    /**
     * @param  string|array<string, mixed>|Closure(self<TEntity>): mixed  $property
     * @return $this
     */
    public function orWhere(string|array|Closure $property, mixed $operator = null, mixed $value = null): self
    {
        if (is_array($property)) {
            return $this->where(fn (self $query): self => $query->where($property), boolean: 'or');
        }

        return func_num_args() === 2
            ? $this->where($property, '=', $operator, 'or')
            : $this->where($property, $operator, $value, 'or');
    }

    /**
     * Written out as a chain of `or`, since Exact has no `in`. Keep the list short: it ends up in the URL.
     *
     * @param  iterable<mixed>  $values
     * @return $this
     */
    public function whereIn(string $property, iterable $values): self
    {
        $parts = [];

        foreach ($values as $value) {
            $parts[] = "{$property} eq ".$this->literal($property, $value);
        }

        $parts !== [] || throw new InvalidQueryException("whereIn({$property}) needs at least one value.");

        return $this->addFilter('('.implode(' or ', array_unique($parts)).')', 'and');
    }

    /**
     * @return $this
     */
    public function whereNull(string $property): self
    {
        return $this->where($property, '=', null);
    }

    /**
     * @return $this
     */
    public function whereNotNull(string $property): self
    {
        return $this->where($property, '!=', null);
    }

    /**
     * @return $this
     */
    public function whereContains(string $property, string $needle): self
    {
        $this->filterable($property);

        return $this->addFilter('substringof('.Cast::literal('string', $needle).",{$property}) eq true", 'and');
    }

    /**
     * An OData expression as is. Escape values yourself, with Cast::literal().
     *
     * @return $this
     */
    public function whereRaw(string $expression): self
    {
        return $this->addFilter("({$expression})", 'and');
    }

    /**
     * Note that Exact warns that sorting makes requests a lot slower.
     *
     * @return $this
     */
    public function orderBy(string $property, string $direction = 'asc'): self
    {
        $this->type($property);
        $this->orders[] = $property.(strtolower($direction) === 'desc' ? ' desc' : '');

        return $this;
    }

    /**
     * @return $this
     */
    public function limit(int $limit): self
    {
        $limit > 0 || throw new InvalidQueryException('The limit must be at least 1.');
        $this->limit = $limit;

        return $this;
    }

    /**
     * Ask for descriptions in another language, such as NL, FR-BE or NL-BE. A few endpoints support it, Items among them.
     *
     * @return $this
     */
    public function inLanguage(string $language): self
    {
        $this->headers['CustomDescriptionLanguage'] = $language;

        return $this;
    }

    /**
     * Arguments of a function endpoint, as name => [type, value]. Nulls are left out.
     *
     * @param  array<string, array{string, mixed}>  $parameters
     * @return $this
     */
    public function withParameters(array $parameters): self
    {
        foreach ($parameters as $name => [$type, $value]) {
            if ($value !== null) {
                $this->parameters[$name] = Cast::literal($type, $value);
            }
        }

        return $this;
    }

    /**
     * Every matching record, across all pages.
     *
     * @return Collection<int, TEntity>
     */
    public function get(): Collection
    {
        return $this->lazy()->collect();
    }

    /**
     * Stream records, holding one page in memory at a time.
     *
     * @return LazyCollection<int, TEntity>
     */
    public function lazy(): LazyCollection
    {
        $query = clone $this;

        return LazyCollection::make(function () use ($query) {
            $left = $query->limit ?? PHP_INT_MAX;

            foreach ($query->pages() as $page) {
                foreach ($page->rows as $row) {
                    yield $query->entity::hydrate($row, $query->map);

                    if (--$left === 0) {
                        return;
                    }
                }
            }
        });
    }

    /**
     * @return TEntity|null
     */
    public function first(): ?Entity
    {
        return (clone $this)->limit(1)->lazy()->first();
    }

    /**
     * Find by key. Uses a filter where possible, since a key that does not exist would count as an error.
     *
     * @return TEntity|null
     */
    public function find(string|int $key): ?Entity
    {
        $property = $this->keyProperty();
        $query = clone $this;
        $query->filters = [];

        return $query->where($property, '=', $key)->first();
    }

    public function exists(): bool
    {
        $query = clone $this;
        $query->select = $this->entity::KEY;
        $query->expand = $query->orders = [];

        return $query->first() !== null;
    }

    public function count(): int
    {
        $this->allows('GET');
        $query = array_intersect_key($this->toQuery(), ['$filter' => true]) + $this->parameters;

        return (int) $this->client->send('GET', $this->path().'/$count', $query, headers: ['Accept' => 'text/plain, application/json'] + $this->headers)->body();
    }

    /**
     * The result of a function endpoint that returns a bare value, such as users/UserHasRights.
     */
    public function value(): mixed
    {
        $this->allows('GET');
        $data = $this->client->get($this->path(), $this->parameters)->json('d');

        return is_array($data) && count($data) === 1 ? reset($data) : $data;
    }

    /**
     * Create a record. Never retried automatically; see OutcomeUnknownException.
     *
     * @param  TEntity|array<string, mixed>  $values
     * @return TEntity
     */
    public function create(Entity|array $values): Entity
    {
        $this->allows('POST');
        $values = $this->plain($values instanceof Entity ? $values->changes() : $values);
        $this->validate($values, creating: true);

        $response = $this->client->post($this->path(), Cast::toBody($values));
        $row = Page::fromResponse($response)->rows[0] ?? [];

        return $this->entity::hydrate($row, $this->map);
    }

    /**
     * Change some properties of a record.
     *
     * @param  array<string, mixed>  $values
     */
    public function update(string|int $key, array $values): void
    {
        $this->allows('PUT');

        if ($values !== []) {
            $values = $this->plain($values);
            $this->validate($values, creating: false);
            $this->client->put($this->keyPath($key), Cast::toBody($values));
        }
    }

    /**
     * Collections as arrays, so that an empty one counts as missing.
     *
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    private function plain(array $values): array
    {
        return array_map(fn (mixed $value): mixed => $value instanceof Enumerable ? $value->all() : $value, $values);
    }

    public function delete(string|int $key): void
    {
        $this->allows('DELETE');
        $this->client->delete($this->keyPath($key));
    }

    /**
     * Create the entity when it has no key yet, otherwise send only what changed.
     *
     * @param  TEntity  $entity
     * @return TEntity
     */
    public function save(Entity $entity): Entity
    {
        $key = $entity->key();

        if ($key === null) {
            return $this->create($entity);
        }

        $changes = $entity->changes();
        unset($changes[$this->keyProperty()]);
        $this->update($key, $changes);

        return $this->entity::hydrate([...$entity->raw(), ...array_filter($changes, fn (mixed $value): bool => ! is_array($value))], $this->map);
    }

    /**
     * The query string options this builder stands for.
     *
     * @return array<string, string>
     */
    public function toQuery(): array
    {
        $select = $this->select;

        if ($select === [] && $this->needsSelect()) {
            $select = array_keys(array_filter($this->entity::TYPES, fn (string $type): bool => ! in_array($type, ['binary', 'mixed'], true)));
        }

        // Expanded rows are only returned when they are selected too.
        if ($select !== []) {
            $select = array_values(array_unique([...$select, ...$this->expand]));
        }

        return array_filter([
            '$select' => implode(',', $select),
            '$expand' => implode(',', $this->expand),
            '$filter' => $this->filterExpression(),
            '$orderby' => implode(',', $this->orders),
            // A response to $top has no link to a next page, so only use it within the first one.
            '$top' => $this->limit !== null && $this->limit <= $this->pageSize() ? (string) $this->limit : '',
        ], fn (string $value): bool => $value !== '');
    }

    /**
     * @internal
     *
     * @return iterable<int, Page>
     */
    public function pages(): iterable
    {
        $this->allows('GET');
        $page = Page::fromResponse($this->client->send('GET', $this->path(), $this->toQuery() + $this->parameters, headers: $this->headers));
        yield $page;

        while ($page->next !== null) {
            $page = Page::fromResponse($this->client->send('GET', $page->next, headers: $this->headers));
            yield $page;
        }
    }

    public function path(): string
    {
        return $this->entity::PREFIX === '{division}/' ? $this->entity::PATH : $this->entity::PREFIX.$this->entity::PATH;
    }

    private function keyPath(string|int $key): string
    {
        $property = $this->keyProperty();

        $type = $this->type($property);
        $literal = Cast::literal($type, $key);

        return $this->path().'('.($type === 'string' ? "'".rawurlencode(substr($literal, 1, -1))."'" : $literal).')';
    }

    private function keyProperty(): string
    {
        return count($this->entity::KEY) === 1
            ? $this->entity::KEY[0]
            : throw new InvalidQueryException("{$this->path()} has no single key; use where() instead.");
    }

    private function pageSize(): int
    {
        return $this->needsSelect() ? 1000 : 60;
    }

    /**
     * Bulk and sync endpoints refuse a request without $select, and many also refuse `*`.
     */
    private function needsSelect(): bool
    {
        return str_starts_with($this->entity::PATH, 'bulk/') || str_starts_with($this->entity::PATH, 'sync/');
    }

    private function literal(string $property, mixed $value): string
    {
        $type = $this->filterable($property);

        if ($value !== null && isset($this->entity::PADDED[$property])) {
            $value = str_pad(trim((string) $value), $this->entity::PADDED[$property], ' ', STR_PAD_LEFT);
        }

        return Cast::literal($type, $value);
    }

    private function filterable(string $property): string
    {
        $type = $this->type($property);
        $allowed = $this->entity::FILTERABLE;

        if ($allowed !== null && ! in_array($property, $allowed, true)) {
            throw new InvalidQueryException("Exact Online does not allow filtering {$this->path()} on [{$property}]. Allowed: ".implode(', ', $allowed).'.');
        }

        return $type;
    }

    private function type(string $property): string
    {
        return $this->entity::TYPES[$property] ?? throw new InvalidQueryException("Exact Online has no property [{$property}] on {$this->path()}.");
    }

    /**
     * @return $this
     */
    private function addFilter(string $expression, string $boolean): self
    {
        $this->filters[] = [$boolean, $expression];

        return $this;
    }

    private function filterExpression(): string
    {
        $expression = '';

        foreach ($this->filters as [$boolean, $part]) {
            $expression .= $expression === '' ? $part : " {$boolean} {$part}";
        }

        return $expression;
    }

    private function allows(string $method): void
    {
        in_array($method, $this->entity::METHODS, true)
            || throw new InvalidQueryException("{$this->path()} does not support {$method}, only ".implode(', ', $this->entity::METHODS).'.');
    }

    /**
     * @param  array<string, mixed>  $values
     */
    private function validate(array $values, bool $creating): void
    {
        if (! config('exact-online.validate', true)) {
            return;
        }

        $problems = [];

        foreach (array_keys($values) as $name) {
            $problems[] = match (true) {
                ! isset($this->entity::TYPES[$name]) && ! isset($this->entity::RELATIONS[$name]) => "{$name} does not exist",
                in_array($name, $this->entity::READ_ONLY, true) => "{$name} is read-only",
                ! $creating && in_array($name, $this->entity::CREATE_ONLY, true) => "{$name} can only be set when creating",
                default => null,
            };
        }

        foreach ($creating ? $this->entity::REQUIRED : [] as $name) {
            $problems[] = isset($values[$name]) && $values[$name] !== [] ? null : "{$name} is mandatory";
        }

        $problems = array_filter($problems);

        $problems === [] || throw new InvalidQueryException("Invalid payload for {$this->path()}: ".implode(', ', $problems).'.');
    }
}
