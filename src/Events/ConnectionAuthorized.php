<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Events;

/**
 * A user completed the OAuth flow for this connection.
 */
class ConnectionAuthorized extends ExactEvent
{
    public function __construct(
        string $connection,
        public readonly ?int $division,
    ) {
        parent::__construct($connection);
    }
}
