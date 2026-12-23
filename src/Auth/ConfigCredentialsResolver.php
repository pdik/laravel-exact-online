<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Auth;

use Illuminate\Contracts\Config\Repository;
use Pdik\ExactOnline\Contracts\CredentialsResolver;
use Pdik\ExactOnline\Enums\Region;
use Pdik\ExactOnline\Exceptions\ConfigurationException;

final readonly class ConfigCredentialsResolver implements CredentialsResolver
{
    public function __construct(private Repository $config) {}

    public function resolve(string $connection): Credentials
    {
        $region = (string) $this->config->get('exact-online.region', 'nl');
        $baseUrl = $this->config->get('exact-online.base_url')
            ?? Region::tryFrom($region)?->baseUrl()
            ?? throw new ConfigurationException("Unknown Exact Online region [{$region}].");

        return new Credentials(
            clientId: (string) $this->config->get('exact-online.client_id'),
            clientSecret: (string) $this->config->get('exact-online.client_secret'),
            redirectUri: (string) $this->config->get('exact-online.redirect_uri'),
            webhookSecrets: array_values(array_filter([
                (string) $this->config->get('exact-online.webhooks.secret'),
                (string) $this->config->get('exact-online.webhooks.previous_secret'),
            ])),
            baseUrl: (string) $baseUrl,
        );
    }
}
