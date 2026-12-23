<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Events;

use Pdik\ExactOnline\Sync\DeletedType;

/**
 * Records of one kind that no longer exist in Exact.
 */
class RecordsDeleted extends ExactEvent
{
    /**
     * @param  DeletedType|int  $type  The number, when Exact added a kind this package does not know.
     * @param  list<string>  $keys
     */
    public function __construct(
        string $connection,
        public readonly int $division,
        public readonly DeletedType|int $type,
        public readonly array $keys,
    ) {
        parent::__construct($connection);
    }
}
