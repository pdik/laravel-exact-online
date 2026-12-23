<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Settings;

use Carbon\CarbonImmutable;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Contracts\Encryption\StringEncrypter;
use Pdik\ExactOnline\Auth\Token;
use Pdik\ExactOnline\Contracts\ResolvesConnections;
use Pdik\ExactOnline\Contracts\SettingsStore;
use Pdik\ExactOnline\Contracts\TokenStore;
use Pdik\ExactOnline\Exceptions\ConfigurationException;

/**
 * Keeps the tokens of a connection in one setting, so that they always change together.
 */
final readonly class SettingsTokenStore implements ResolvesConnections, TokenStore
{
    private SettingsStore $settings;

    public function __construct(SettingsStore $settings, private StringEncrypter $encrypter)
    {
        $this->settings = $settings instanceof DatabaseSettings ? $settings->outsideTransactions() : $settings;
    }

    public function find(string $connection): ?Token
    {
        $value = $this->settings->get(SettingsKey::for('token', $connection));

        if ($value === null) {
            return null;
        }

        try {
            $setting = json_decode($value, true, flags: JSON_THROW_ON_ERROR);
            $tokens = json_decode($this->encrypter->decryptString($setting['tokens'] ?? ''), true, flags: JSON_THROW_ON_ERROR);
        } catch (DecryptException|\JsonException $exception) {
            throw new ConfigurationException("The tokens of connection [{$connection}] cannot be read. Either APP_KEY has changed or the settings column is too short for them. Fix that, or connect again.", previous: $exception);
        }

        return new Token($tokens['access'], $tokens['refresh'], CarbonImmutable::createFromTimestamp($tokens['expires'], date_default_timezone_get()), $setting['division']);
    }

    public function save(string $connection, Token $token): void
    {
        $this->settings->put(SettingsKey::for('token', $connection), json_encode([
            // Readable, because a webhook is matched by it.
            'division' => $token->division,
            'tokens' => $this->encrypter->encryptString(json_encode([
                'access' => $token->accessToken,
                'refresh' => $token->refreshToken,
                'expires' => $token->expiresAt->getTimestamp(),
            ], JSON_THROW_ON_ERROR)),
        ], JSON_THROW_ON_ERROR));
    }

    public function forget(string $connection): void
    {
        $this->settings->forget(SettingsKey::for('token', $connection));
    }

    public function connectionsForDivision(int $division): array
    {
        $prefix = SettingsKey::for('token', '');
        $found = array_filter($this->settings->startingWith($prefix), fn (string $value): bool => (json_decode($value, true)['division'] ?? null) === $division);

        return array_map(fn (string $key): string => rawurldecode(substr($key, strlen($prefix))), array_keys($found));
    }
}
