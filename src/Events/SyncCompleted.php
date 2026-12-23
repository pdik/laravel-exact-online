<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Events;

/**
 * A sync stream was read to the end and its cursor was stored.
 */
class SyncCompleted extends ExactEvent
{
    public function __construct(
        string $connection,
        public readonly int $division,
        public readonly string $entity,
        public readonly int $count,
        public readonly int $cursor,
    ) {
        parent::__construct($connection);
    }
}
