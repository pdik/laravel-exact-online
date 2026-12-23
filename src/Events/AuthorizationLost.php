<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Events;

/**
 * Exact no longer accepts the refresh token. Ask the user to connect again.
 */
class AuthorizationLost extends ExactEvent
{
    public function __construct(
        string $connection,
        public readonly string $reason,
    ) {
        parent::__construct($connection);
    }
}
