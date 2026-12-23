<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Events;

/**
 * Base of every event this package fires. Listen to a concrete class, or replace it through config.
 */
abstract class ExactEvent
{
    public function __construct(public readonly string $connection) {}
}
