<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Settings;

/**
 * @internal
 */
final class SettingsKey
{
    /**
     * The parts are encoded, so that no connection name can pass for part of another key.
     */
    public static function for(string $kind, string|int ...$parts): string
    {
        return implode(':', [config('exact-online.settings.prefix') ?? 'exact-online', $kind, ...array_map(rawurlencode(...), array_map(strval(...), array_values($parts)))]);
    }
}
