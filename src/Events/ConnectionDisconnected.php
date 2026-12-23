<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Events;

/**
 * The stored tokens of this connection were removed.
 */
class ConnectionDisconnected extends ExactEvent
{
    public function __construct(
        string $connection,
        public readonly ?int $division,
    ) {
        parent::__construct($connection);
    }
}
