<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Sync;

final readonly class SyncResult
{
    public function __construct(
        public string $entity,
        public int $count,
        public int $cursor,
        /** Read from the start: rows you hold that did not come by no longer exist. */
        public bool $full,
    ) {}
}
