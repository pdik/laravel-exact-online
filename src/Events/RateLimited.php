<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Events;

/**
 * A request was held back or refused because a call budget is used up.
 */
class RateLimited extends ExactEvent
{
    public function __construct(
        string $connection,
        public readonly ?int $division,
        public readonly int $retryAfter,
        public readonly bool $daily,
    ) {
        parent::__construct($connection);
    }
}
