<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Exceptions;

/**
 * Exact could not be reached, and nothing was changed there.
 */
class ConnectionFailedException extends ExactOnlineException
{
    public function isTransient(): bool
    {
        return true;
    }
}
