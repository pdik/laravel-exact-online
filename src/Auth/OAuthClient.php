<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Auth;

use Carbon\CarbonImmutable;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Response;
use Pdik\ExactOnline\Exceptions\AuthorizationLostException;
use Pdik\ExactOnline\Exceptions\ConnectionFailedException;
use Pdik\ExactOnline\Exceptions\TokenRequestException;

/**
 * The bare OAuth calls. Stateless: storing, locking and events live in TokenManager.
 */
final readonly class OAuthClient
{
    public function __construct(
        private Factory $http,
        private Repository $config,
    ) {}

    public function authorizationUrl(Credentials $credentials, string $state, bool $forceLogin = false): string
    {
        return $credentials->baseUrl.'/api/oauth2/auth?'.http_build_query([
            'client_id' => $credentials->clientId,
            'redirect_uri' => $credentials->redirectUri,
            'response_type' => 'code',
            'force_login' => $forceLogin ? '1' : '0',
            'state' => $state,
        ]);
    }

    public function exchange(Credentials $credentials, string $code): Token
    {
        return $this->requestToken($credentials, [
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => $credentials->redirectUri,
        ]);
    }

    /**
     * Never retried: the refresh token is spent as soon as Exact has seen it.
     */
    public function refresh(Credentials $credentials, Token $token): Token
    {
        return $this->requestToken($credentials, [
            'grant_type' => 'refresh_token',
            'refresh_token' => $token->refreshToken,
        ])->withDivision($token->division);
    }

    /**
     * @param  array<string, string>  $payload
     */
    private function requestToken(Credentials $credentials, array $payload): Token
    {
        $requestedAt = CarbonImmutable::now();

        try {
            $response = $this->http->asForm()
                ->acceptJson()
                ->connectTimeout((int) $this->config->get('exact-online.http.connect_timeout', 5))
                ->timeout((int) $this->config->get('exact-online.http.timeout', 30))
                ->post($credentials->baseUrl.'/api/oauth2/token', $payload + [
                    'client_id' => $credentials->clientId,
                    'client_secret' => $credentials->clientSecret,
                ]);
        } catch (ConnectionException $exception) {
            throw new ConnectionFailedException('Could not reach the Exact Online token endpoint.', previous: $exception);
        }

        $this->ensureSuccessful($response, $payload['grant_type']);

        return new Token(
            accessToken: (string) $response->json('access_token'),
            refreshToken: (string) $response->json('refresh_token'),
            expiresAt: $requestedAt->addSeconds((int) $response->json('expires_in', 600)),
        );
    }

    private function ensureSuccessful(Response $response, string $grant): void
    {
        if ($response->successful() && filled($response->json('access_token')) && filled($response->json('refresh_token'))) {
            return;
        }

        $error = $response->json('error');
        $error = is_string($error) ? $error : 'unknown_error';
        $description = $response->json('error_description');
        $description = is_string($description) ? $description : '';

        // Sent as access_denied, under both 400 and 401, while the connection is perfectly fine.
        if (str_contains($description.$response->header('Reason'), 'not expired') || str_contains($response->header('Reason'), 'TooEarly')) {
            throw new TokenRequestException('Exact Online refuses a new token until the current one is 9.5 minutes old.', $response->status(), 'too_early');
        }

        $lost = $error === 'invalid_grant'
            || ($response->status() === 401 && $error !== 'invalid_client')
            || preg_match('/old refresh token|chainId|already been processed|handle could not be extracted/i', $description) === 1;

        // The description is left out on purpose: messages end up in logs.
        if ($grant === 'refresh_token' && $lost) {
            throw new AuthorizationLostException("Exact Online rejected the refresh token ({$error}); the user has to authorise again.");
        }

        throw new TokenRequestException("Exact Online token request failed with HTTP {$response->status()} ({$error}).", $response->status(), $error);
    }
}
