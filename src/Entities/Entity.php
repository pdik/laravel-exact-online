<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities;

use ArrayAccess;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Jsonable;
use JsonSerializable;
use Pdik\ExactOnline\Exceptions\InvalidQueryException;
use Pdik\ExactOnline\Support\Cast;

/**
 * A record from Exact Online. Property names are Exact's own; the generated subclasses describe them.
 *
 * Extend a generated class and register it under `exact-online.entities` to add your own behaviour.
 *
 * @implements ArrayAccess<string, mixed>
 * @implements Arrayable<string, mixed>
 */
abstract class Entity implements Arrayable, ArrayAccess, Jsonable, JsonSerializable
{
    /** Path below the division. */
    public const string PATH = '';

    public const string PREFIX = '{division}/';

    /** @var list<string> */
    public const array METHODS = [];

    /** @var list<string> */
    public const array KEY = ['ID'];

    /** Scope the app registration needs. */
    public const ?string SCOPE = null;

    public const bool BETA = false;

    public const bool WEBHOOK = false;

    /** @var array<string, string> */
    public const array TYPES = [];

    /** @var array<string, class-string<Entity>> */
    public const array RELATIONS = [];

    /** @var list<string> Mandatory when creating. */
    public const array REQUIRED = [];

    /** @var list<string> Never accepted in a payload. */
    public const array READ_ONLY = [];

    /** @var list<string> Accepted when creating, not when updating. */
    public const array CREATE_ONLY = [];

    /** @var list<string>|null Null when Exact does not restrict filters on this endpoint. */
    public const ?array FILTERABLE = null;

    /** @var array<string, int> Codes that Exact pads with leading spaces to a fixed length. */
    public const array PADDED = [];

    /** @var array<string, true> */
    private array $changed = [];

    /**
     * @param  array<string, mixed>  $attributes
     */
    final public function __construct(protected array $attributes = [])
    {
        $this->changed = array_fill_keys(array_keys($attributes), true);
    }

    /**
     * Build an entity from an API response.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function hydrate(array $attributes, EntityMap $map): static
    {
        unset($attributes['__metadata']);

        foreach (static::RELATIONS as $name => $class) {
            $value = $attributes[$name] ?? null;

            // A relation that was not expanded is only a link.
            if (! is_array($value) || isset($value['__deferred'])) {
                unset($attributes[$name]);

                continue;
            }

            $class = $map->resolve($class);
            $rows = $value['results'] ?? $value;
            $rows = array_is_list($rows) ? $rows : [$rows];
            $attributes[$name] = array_map(fn (array|Entity $row): Entity => $row instanceof Entity ? $row : $class::hydrate($row, $map), $rows);
        }

        $entity = new static($attributes);
        $entity->changed = [];

        return $entity;
    }

    /**
     * The value that identifies this record, or null when it was not selected or has a composite key.
     */
    public function key(): string|int|null
    {
        $value = count(static::KEY) === 1 ? $this->get(static::KEY[0]) : null;

        return is_string($value) || is_int($value) ? $value : null;
    }

    public function get(string $name): mixed
    {
        if (array_key_exists($name, $this->attributes)) {
            return isset(static::RELATIONS[$name])
                ? $this->attributes[$name]
                : Cast::fromApi(static::TYPES[$name] ?? 'mixed', $this->attributes[$name]);
        }

        if (isset(static::TYPES[$name]) || isset(static::RELATIONS[$name])) {
            return null;
        }

        throw new InvalidQueryException('Exact Online has no property ['.$name.'] on '.static::PATH.'.');
    }

    public function set(string $name, mixed $value): static
    {
        $this->attributes[$name] = $value;
        $this->changed[$name] = true;

        return $this;
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function fill(array $attributes): static
    {
        foreach ($attributes as $name => $value) {
            $this->set($name, $value);
        }

        return $this;
    }

    /**
     * Values set since the entity was loaded or saved.
     *
     * @return array<string, mixed>
     */
    public function changes(): array
    {
        return array_intersect_key($this->attributes, $this->changed);
    }

    /**
     * Values exactly as Exact sent them.
     *
     * @return array<string, mixed>
     */
    public function raw(): array
    {
        return $this->attributes;
    }

    public function toArray(): array
    {
        $values = [];

        foreach (array_keys($this->attributes) as $name) {
            $value = $this->get($name);
            $values[$name] = is_array($value) && isset(static::RELATIONS[$name])
                ? array_map(fn (mixed $row): mixed => $row instanceof self ? $row->toArray() : $row, $value)
                : $value;
        }

        return $values;
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    public function toJson($options = 0): string
    {
        return json_encode($this, $options | JSON_THROW_ON_ERROR);
    }

    public function __get(string $name): mixed
    {
        return $this->get($name);
    }

    public function __set(string $name, mixed $value): void
    {
        $this->set($name, $value);
    }

    public function __isset(string $name): bool
    {
        return isset($this->attributes[$name]);
    }

    public function __unset(string $name): void
    {
        unset($this->attributes[$name], $this->changed[$name]);
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->attributes[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->get($offset);
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        $this->set((string) $offset, $value);
    }

    public function offsetUnset(mixed $offset): void
    {
        $this->__unset($offset);
    }
}
