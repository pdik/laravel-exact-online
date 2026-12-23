<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Contracts;

use Pdik\ExactOnline\Auth\Token;

/**
 * Persists tokens per connection. Exact rotates the refresh token on every refresh, so:
 *
 * - find() must read from the source of truth, never from an in-memory copy;
 * - save() must be durable before it returns.
 */
interface TokenStore
{
    public function find(string $connection): ?Token;

    public function save(string $connection, Token $token): void;

    public function forget(string $connection): void;
}
