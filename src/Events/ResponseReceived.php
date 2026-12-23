<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Events;

/**
 * Exact answered a request. Useful for logging and metrics; bodies are left out because they hold business data.
 */
class ResponseReceived extends ExactEvent
{
    public function __construct(
        string $connection,
        public readonly string $method,
        public readonly string $path,
        public readonly int $status,
        public readonly float $milliseconds,
        public readonly ?int $division,
        public readonly ?int $dailyRemaining,
        public readonly ?int $minutelyRemaining,
    ) {
        parent::__construct($connection);
    }
}
