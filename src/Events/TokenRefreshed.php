<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Events;

use Carbon\CarbonImmutable;

/**
 * The access and refresh token were rotated and stored. Carries no secrets.
 */
class TokenRefreshed extends ExactEvent
{
    public function __construct(
        string $connection,
        public readonly CarbonImmutable $expiresAt,
    ) {
        parent::__construct($connection);
    }
}
