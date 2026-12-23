<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Exceptions;

/**
 * Exact is overloaded, in maintenance or timed out.
 */
class ServerException extends RequestException
{
    public function isTransient(): bool
    {
        return true;
    }
}
