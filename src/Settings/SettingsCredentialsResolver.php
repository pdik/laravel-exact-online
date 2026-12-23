<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Settings;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Contracts\Encryption\StringEncrypter;
use Pdik\ExactOnline\Auth\ConfigCredentialsResolver;
use Pdik\ExactOnline\Auth\Credentials;
use Pdik\ExactOnline\Contracts\CredentialsResolver;
use Pdik\ExactOnline\Contracts\SettingsStore;
use Pdik\ExactOnline\Exceptions\ConfigurationException;

/**
 * App registrations saved per connection. A connection without one uses the registration in the config.
 */
final readonly class SettingsCredentialsResolver implements CredentialsResolver
{
    public function __construct(
        private SettingsStore $settings,
        private StringEncrypter $encrypter,
        private ConfigCredentialsResolver $config,
    ) {}

    public function resolve(string $connection): Credentials
    {
        $value = $this->settings->get(SettingsKey::for('credentials', $connection));

        if ($value === null) {
            return $this->config->resolve($connection);
        }

        try {
            $credentials = json_decode($this->encrypter->decryptString($value), true, flags: JSON_THROW_ON_ERROR);
        } catch (DecryptException|\JsonException $exception) {
            throw new ConfigurationException("The app registration of connection [{$connection}] cannot be read. Either APP_KEY has changed or the settings column is too short for it.", previous: $exception);
        }

        return new Credentials(...$credentials);
    }

    public function save(string $connection, Credentials $credentials): void
    {
        $this->settings->put(SettingsKey::for('credentials', $connection), $this->encrypter->encryptString(json_encode([
            'clientId' => $credentials->clientId,
            'clientSecret' => $credentials->clientSecret,
            'redirectUri' => $credentials->redirectUri,
            'webhookSecrets' => $credentials->webhookSecrets,
            'baseUrl' => $credentials->baseUrl,
        ], JSON_THROW_ON_ERROR)));
    }

    public function forget(string $connection): void
    {
        $this->settings->forget(SettingsKey::for('credentials', $connection));
    }
}
