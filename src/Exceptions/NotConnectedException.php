<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Exceptions;

/**
 * There are no tokens for this connection.
 */
class NotConnectedException extends ExactOnlineException
{
    public static function for(string $connection): self
    {
        return new self("Exact Online connection [{$connection}] is not authorised yet.");
    }
}
