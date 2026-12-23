<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Auth\Stores;

use Pdik\ExactOnline\Auth\Token;
use Pdik\ExactOnline\Contracts\ResolvesConnections;
use Pdik\ExactOnline\Contracts\TokenStore;

/**
 * Keeps tokens for the length of the process. Meant for tests.
 */
final class ArrayTokenStore implements ResolvesConnections, TokenStore
{
    /** @var array<string, Token> */
    private array $tokens = [];

    public function find(string $connection): ?Token
    {
        return $this->tokens[$connection] ?? null;
    }

    public function save(string $connection, Token $token): void
    {
        $this->tokens[$connection] = $token;
    }

    public function forget(string $connection): void
    {
        unset($this->tokens[$connection]);
    }

    public function connectionsForDivision(int $division): array
    {
        return array_map(strval(...), array_keys(array_filter($this->tokens, fn (Token $token): bool => $token->division === $division)));
    }
}
