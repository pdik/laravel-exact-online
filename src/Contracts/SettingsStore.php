<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Contracts;

/**
 * A key/value table of your app, for keeping tokens, app registrations and sync cursors in. Secrets arrive encrypted.
 *
 * Values run to several thousand characters, so they need a text column. Read from the source of truth, not from a cache.
 */
interface SettingsStore
{
    public function get(string $key): ?string;

    public function put(string $key, string $value): void;

    public function forget(string $key): void;

    /**
     * @return array<string, string> Values by key.
     */
    public function startingWith(string $prefix): array;
}
