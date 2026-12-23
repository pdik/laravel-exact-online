<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Exceptions;

/**
 * A query or payload that Exact would refuse, caught before spending an API call on it.
 */
class InvalidQueryException extends ExactOnlineException
{
    //
}
