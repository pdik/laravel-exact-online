<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Exceptions;

/**
 * The request itself is wrong, for example a missing or invalid value. Sending it again will not help.
 */
class RequestRejectedException extends RequestException
{
    //
}
