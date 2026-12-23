<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Settings;

use Pdik\ExactOnline\Contracts\CursorStore;
use Pdik\ExactOnline\Contracts\SettingsStore;

/**
 * Takes part in a transaction of the caller: when your changes roll back, so does the cursor.
 */
final readonly class SettingsCursorStore implements CursorStore
{
    public function __construct(private SettingsStore $settings) {}

    public function get(string $connection, int $division, string $stream): ?int
    {
        $timestamp = $this->settings->get(SettingsKey::for('cursor', $connection, $division, $stream));

        return $timestamp === null ? null : (int) $timestamp;
    }

    public function put(string $connection, int $division, string $stream, int $timestamp): void
    {
        $this->settings->put(SettingsKey::for('cursor', $connection, $division, $stream), (string) $timestamp);
    }

    public function reset(string $connection, int $division, ?string $stream = null): void
    {
        $keys = $stream === null
            ? array_keys($this->settings->startingWith(SettingsKey::for('cursor', $connection, $division, '')))
            : [SettingsKey::for('cursor', $connection, $division, $stream)];

        array_walk($keys, fn (string $key) => $this->settings->forget($key));
    }
}
