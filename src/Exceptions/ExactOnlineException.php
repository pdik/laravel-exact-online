<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Exceptions;

use RuntimeException;

abstract class ExactOnlineException extends RuntimeException
{
    /**
     * Whether the same call may succeed later without anybody changing anything.
     */
    public function isTransient(): bool
    {
        return false;
    }
}
