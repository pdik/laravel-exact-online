<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Exceptions;

/**
 * The refresh token is no longer accepted. Only the user can fix this, by connecting again.
 */
class AuthorizationLostException extends ExactOnlineException
{
    //
}
