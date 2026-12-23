<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Exceptions;

/**
 * A POST was sent but no answer came back: the record may or may not exist. Look it up before sending again.
 */
class OutcomeUnknownException extends ExactOnlineException
{
    //
}
