<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Sync;

use DateTimeInterface;
use Illuminate\Support\Collection;
use Pdik\ExactOnline\Contracts\CursorStore;
use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\Entities\EntityMap;
use Pdik\ExactOnline\Entities\Sync\Deleted;
use Pdik\ExactOnline\Entities\Sync\LogisticsSupplierItem;
use Pdik\ExactOnline\Entities\System\Division;
use Pdik\ExactOnline\Events\RecordsChanged;
use Pdik\ExactOnline\Events\RecordsDeleted;
use Pdik\ExactOnline\Events\SyncCompleted;
use Pdik\ExactOnline\Events\SyncStarted;
use Pdik\ExactOnline\Exceptions\InvalidQueryException;
use Pdik\ExactOnline\Http\ExactClient;
use Pdik\ExactOnline\Query\Page;
use Pdik\ExactOnline\Support\Cast;
use Pdik\ExactOnline\Support\EventDispatcher;

/**
 * Keeps a local copy up to date through the sync endpoints: 1000 records per call and only what changed.
 *
 * A cursor moves on once its stream was handled completely, so an interrupted run repeats records. Upsert by ID.
 */
final readonly class Synchronizer
{
    private const string DELETED = 'Deleted';

    private const string MOVED = '@division-moved';

    private const string HR_LINKED = '@division-hr-linked';

    private const string DELETIONS_READ = '@deletions-read';

    /** Exact forgets deletions after two months. */
    private const int DELETION_LOG_SECONDS = 58 * 86400;

    public function __construct(
        private ExactClient $client,
        private CursorStore $cursors,
        private EventDispatcher $events,
        private EntityMap $entities,
    ) {}

    /**
     * Read several streams and then the deletions, starting over when old cursors can no longer be trusted.
     *
     * @param  array<int|class-string<Entity>, class-string<Entity>|list<string>>  $entities  Classes, or class => properties to read.
     * @return array<string, SyncResult>
     */
    public function run(array $entities): array
    {
        $this->resetWhenStale(includingDeletions: true);
        $results = [];

        foreach ($entities as $entity => $select) {
            [$entity, $select] = is_int($entity) ? [$select, []] : [$entity, $select];
            $results[(string) $entity] = $this->readChanges((string) $entity, null, (array) $select);
        }

        $results[Deleted::class] = $this->readDeletions(null);

        return $results;
    }

    /**
     * Read one stream from where the last run ended. Without a callback every page is fired as RecordsChanged.
     *
     * @param  class-string<Entity>  $entity  One of the Entities\Sync classes.
     * @param  (callable(Collection<int, Entity>): mixed)|null  $onPage
     * @param  list<string>  $select
     */
    public function changes(string $entity, ?callable $onPage = null, array $select = []): SyncResult
    {
        $this->ensureSyncEntity($entity);
        $this->resetWhenStale(includingDeletions: false);

        return $this->readChanges($entity, $onPage, $select);
    }

    /**
     * @param  class-string<Entity>  $entity
     * @param  (callable(Collection<int, Entity>): mixed)|null  $onPage
     * @param  list<string>  $select
     */
    private function readChanges(string $entity, ?callable $onPage, array $select): SyncResult
    {
        $this->ensureSyncEntity($entity);
        $division = $this->client->division();
        $class = $this->entities->resolve($entity);
        $onPage ??= fn (Collection $records) => $this->events->dispatch(new RecordsChanged($this->client->connection, $division, $entity, $records));

        if ($select !== []) {
            $identifiers = array_filter(['ID', 'EntryID', 'Timestamp'], fn (string $name): bool => isset($entity::TYPES[$name]));
            $select = array_values(array_unique([...$identifiers, ...$select]));
        }

        return $this->read($entity, $entity::PATH, $select,
            function (array $rows) use ($onPage, $class): void {
                $onPage(new Collection(array_map(fn (array $row): Entity => $class::hydrate($row, $this->entities), $rows)));
            });
    }

    /**
     * Read what was deleted since the last run, for all kinds of records at once.
     *
     * @param  (callable(DeletedType|int, list<string>): mixed)|null  $onDeleted
     */
    public function deletions(?callable $onDeleted = null): SyncResult
    {
        $this->resetWhenStale(includingDeletions: true);

        return $this->readDeletions($onDeleted);
    }

    /**
     * @param  (callable(DeletedType|int, list<string>): mixed)|null  $onDeleted
     */
    private function readDeletions(?callable $onDeleted): SyncResult
    {
        $division = $this->client->division();
        $onDeleted ??= fn (DeletedType|int $type, array $keys) => $this->events->dispatch(new RecordsDeleted($this->client->connection, $division, $type, $keys));

        $result = $this->read(Deleted::class, self::DELETED, ['ID', 'Timestamp', 'EntityKey', 'EntityType'], function (array $rows) use ($onDeleted): void {
            foreach ((new Collection($rows))->groupBy('EntityType') as $type => $group) {
                $onDeleted(DeletedType::tryFrom((int) $type) ?? (int) $type, $group->pluck('EntityKey')->map(strval(...))->values()->all());
            }
        });

        $this->cursors->put($this->client->connection, $division, self::DELETIONS_READ, now()->getTimestamp());

        return $result;
    }

    /**
     * Skip history: let the next run start with records modified on or after this moment.
     *
     * @param  class-string<Entity>  $entity
     */
    public function startFrom(string $entity, DateTimeInterface $modified): void
    {
        $this->ensureSyncEntity($entity);
        $name = $entity === LogisticsSupplierItem::class ? 'Items' : class_basename(str_replace('/', '\\', $entity::PATH));

        // This endpoint refuses every OData option, so it bypasses the query builder.
        $response = $this->client->get('read/sync/Sync/SyncTimestamp', [
            'modified' => Cast::literal('datetime', $modified),
            'endPoint' => Cast::literal('string', $name),
        ]);
        $timestamp = Page::fromResponse($response)->rows[0]['TimeStampAsBigInt'] ?? null;

        is_numeric($timestamp) || throw new InvalidQueryException("Exact Online has no sync timestamp for {$name} from that date on.");

        // Settle this now, or the next run would throw the new starting point away with the stale cursors.
        $this->resetWhenStale(includingDeletions: true);

        // The stream returns what comes after the cursor, and the record found should be included.
        $this->cursors->put($this->client->connection, $this->client->division(), $entity::PATH, max(1, (int) $timestamp - 1));
    }

    /**
     * Forget the cursor of one stream, or of all of them, so that the next run reads everything.
     *
     * @param  class-string<Entity>|null  $entity
     */
    public function reset(?string $entity = null): void
    {
        $this->cursors->reset($this->client->connection, $this->client->division(), match ($entity) {
            null => null,
            Deleted::class => self::DELETED,
            default => $entity::PATH,
        });
    }

    /**
     * @param  class-string<Entity>  $entity
     * @param  list<string>  $select
     * @param  callable(list<array<string, mixed>>): void  $handle
     */
    private function read(string $entity, string $stream, array $select, callable $handle): SyncResult
    {
        $connection = $this->client->connection;
        $division = $this->client->division();
        $cursor = $this->cursors->get($connection, $division, $stream);
        $full = $cursor === null;
        $from = $highest = $cursor ?? 1;
        $count = 0;

        $this->events->dispatch(new SyncStarted($connection, $division, $entity, $from, $full));

        foreach ($this->client->query($entity)->select($select)->where('Timestamp', '>', $from)->pages() as $page) {
            if ($page->rows === []) {
                continue;
            }

            $handle($page->rows);
            $count += count($page->rows);
            $highest = max($highest, ...array_map(fn (array $row): int => (int) ($row['Timestamp'] ?? 0), $page->rows));
        }

        $this->cursors->put($connection, $division, $stream, $highest);
        $this->events->dispatch(new SyncCompleted($connection, $division, $entity, $count, $highest));

        return new SyncResult($entity, $count, $highest, $full);
    }

    /**
     * Moving a division to another database or linking it to HR renumbers all its timestamps, and deletions are only
     * logged for a while. Old cursors would then skip records without any error.
     */
    private function resetWhenStale(bool $includingDeletions): void
    {
        $connection = $this->client->connection;
        $division = $this->client->division();
        $record = $this->client->query(Division::class)->select('Code', 'DivisionMoveDate', 'DivisionHRLinkUnlinkDate')->find($division);
        $markers = [
            self::MOVED => $record?->DivisionMoveDate?->getTimestamp() ?? 0,
            self::HR_LINKED => $record?->DivisionHRLinkUnlinkDate?->getTimestamp() ?? 0,
        ];
        $deletionsRead = $this->cursors->get($connection, $division, self::DELETIONS_READ);
        $stale = $includingDeletions && $deletionsRead !== null && $deletionsRead < now()->getTimestamp() - self::DELETION_LOG_SECONDS;

        foreach ($markers as $marker => $value) {
            $known = $this->cursors->get($connection, $division, $marker);
            $stale = $stale || ($known !== null && $known !== $value);
        }

        if ($stale) {
            $this->cursors->reset($connection, $division);
        }

        foreach ($markers as $marker => $value) {
            $this->cursors->put($connection, $division, $marker, $value);
        }

        // Counts from the first run, also when that one fails halfway.
        if ($stale || $deletionsRead === null) {
            $this->cursors->put($connection, $division, self::DELETIONS_READ, now()->getTimestamp());
        }
    }

    /**
     * @param  class-string<Entity>  $entity
     */
    private function ensureSyncEntity(string $entity): void
    {
        is_subclass_of($entity, Entity::class) && str_starts_with($entity::PATH, 'sync/') && $entity !== Deleted::class
            || throw new InvalidQueryException("[{$entity}] is not a sync entity; pick a class from Pdik\\ExactOnline\\Entities\\Sync.");
    }
}
