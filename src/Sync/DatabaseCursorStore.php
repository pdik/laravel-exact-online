<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Sync;

use Pdik\ExactOnline\Contracts\CursorStore;
use Pdik\ExactOnline\Models\ExactSyncCursor;

final class DatabaseCursorStore implements CursorStore
{
    public function get(string $connection, int $division, string $stream): ?int
    {
        $timestamp = ExactSyncCursor::query()->useWritePdo()->where(compact('connection', 'division', 'stream'))->value('timestamp');

        return $timestamp === null ? null : (int) $timestamp;
    }

    public function put(string $connection, int $division, string $stream, int $timestamp): void
    {
        ExactSyncCursor::query()->useWritePdo()->updateOrCreate(compact('connection', 'division', 'stream'), ['timestamp' => $timestamp]);
    }

    public function reset(string $connection, int $division, ?string $stream = null): void
    {
        ExactSyncCursor::query()
            ->where(compact('connection', 'division'))
            ->when($stream !== null, fn ($query) => $query->where('stream', $stream))
            ->delete();
    }
}
