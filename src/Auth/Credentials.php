<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Auth;

use Pdik\ExactOnline\Exceptions\ConfigurationException;
use SensitiveParameter;

/**
 * The app registration in the Exact Online App Center plus the country site it belongs to.
 */
final readonly class Credentials
{
    public string $baseUrl;

    public function __construct(
        public string $clientId,
        #[SensitiveParameter]
        public string $clientSecret,
        public string $redirectUri,
        /** @var list<string> The app's webhook secret, which is not the client secret. More than one while rotating. */
        #[SensitiveParameter]
        public array $webhookSecrets = [],
        string $baseUrl = 'https://start.exactonline.nl',
    ) {
        if ($clientId === '' || $clientSecret === '') {
            throw new ConfigurationException('Exact Online client id and client secret are not configured.');
        }

        $this->baseUrl = rtrim($baseUrl, '/');
    }

    /**
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        return ['clientId' => $this->clientId, 'clientSecret' => '***', 'webhookSecrets' => count($this->webhookSecrets), 'redirectUri' => $this->redirectUri, 'baseUrl' => $this->baseUrl];
    }
}
