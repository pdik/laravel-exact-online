<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Events;

use Illuminate\Support\Collection;
use Pdik\ExactOnline\Entities\Entity;

/**
 * A page of new or changed records read by the synchroniser. Upsert them by their ID.
 */
class RecordsChanged extends ExactEvent
{
    /**
     * @param  class-string<Entity>  $entity
     * @param  Collection<int, Entity>  $records
     */
    public function __construct(
        string $connection,
        public readonly int $division,
        public readonly string $entity,
        public readonly Collection $records,
    ) {
        parent::__construct($connection);
    }
}
