<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Sync;

use Pdik\ExactOnline\Contracts\CursorStore;

/**
 * Forgets everything when the process ends. Meant for tests.
 */
final class ArrayCursorStore implements CursorStore
{
    /** @var array<string, array<string, int>> */
    private array $cursors = [];

    public function get(string $connection, int $division, string $stream): ?int
    {
        return $this->cursors["{$connection}:{$division}"][$stream] ?? null;
    }

    public function put(string $connection, int $division, string $stream, int $timestamp): void
    {
        $this->cursors["{$connection}:{$division}"][$stream] = $timestamp;
    }

    public function reset(string $connection, int $division, ?string $stream = null): void
    {
        if ($stream === null) {
            unset($this->cursors["{$connection}:{$division}"]);
        } else {
            unset($this->cursors["{$connection}:{$division}"][$stream]);
        }
    }
}
