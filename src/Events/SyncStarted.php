<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Events;

/**
 * A sync stream starts reading.
 */
class SyncStarted extends ExactEvent
{
    public function __construct(
        string $connection,
        public readonly int $division,
        public readonly string $entity,
        public readonly int $from,
        public readonly bool $full,
    ) {
        parent::__construct($connection);
    }
}
