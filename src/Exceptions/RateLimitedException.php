<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Exceptions;

/**
 * A call budget is used up: per minute, per day, or the hourly error budget of one endpoint.
 */
class RateLimitedException extends ExactOnlineException
{
    public function __construct(
        string $message,
        public readonly int $retryAfter,
        public readonly bool $daily = false,
    ) {
        parent::__construct($message, 429);
    }

    public function isTransient(): bool
    {
        return true;
    }
}
