<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Exceptions;

/**
 * The token endpoint refused a request for a reason other than a lost authorisation.
 */
class TokenRequestException extends ExactOnlineException
{
    public function __construct(string $message, public readonly int $status, public readonly string $error)
    {
        parent::__construct($message, $status);
    }

    /**
     * Exact hands out a new token only once the current one is 9.5 minutes old.
     */
    public function isTooEarly(): bool
    {
        return $this->error === 'too_early';
    }

    public function isTransient(): bool
    {
        return $this->isTooEarly() || $this->status >= 500 || $this->status === 429;
    }
}
