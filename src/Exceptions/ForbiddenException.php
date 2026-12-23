<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Exceptions;

/**
 * The user, the app scope or the licence does not allow this call. See the reason for which one.
 */
class ForbiddenException extends RequestException
{
    //
}
