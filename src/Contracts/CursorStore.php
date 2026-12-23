<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Contracts;

/**
 * Remembers how far each sync stream has been read.
 */
interface CursorStore
{
    public function get(string $connection, int $division, string $stream): ?int;

    public function put(string $connection, int $division, string $stream, int $timestamp): void;

    public function reset(string $connection, int $division, ?string $stream = null): void;
}
