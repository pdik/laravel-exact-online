<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Auth;

use Illuminate\Contracts\Cache\Factory as CacheFactory;
use Illuminate\Contracts\Cache\LockProvider;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Encryption\DecryptException;
use Pdik\ExactOnline\Contracts\CredentialsResolver;
use Pdik\ExactOnline\Contracts\TokenStore;
use Pdik\ExactOnline\Events\AuthorizationLost;
use Pdik\ExactOnline\Events\TokenRefreshed;
use Pdik\ExactOnline\Exceptions\AuthorizationLostException;
use Pdik\ExactOnline\Exceptions\ConfigurationException;
use Pdik\ExactOnline\Exceptions\ConnectionFailedException;
use Pdik\ExactOnline\Exceptions\NotConnectedException;
use Pdik\ExactOnline\Exceptions\TokenRequestException;
use Pdik\ExactOnline\Support\EventDispatcher;

/**
 * Hands out valid access tokens. Refreshes are serialised per connection, because Exact
 * invalidates a refresh token on first use: two parallel refreshes would cut the connection.
 */
final readonly class TokenManager
{
    public function __construct(
        private TokenStore $store,
        private OAuthClient $oauth,
        private CredentialsResolver $credentials,
        private CacheFactory $cache,
        private Repository $config,
        private EventDispatcher $events,
    ) {}

    public function current(string $connection): Token
    {
        $token = $this->store->find($connection) ?? throw NotConnectedException::for($connection);

        return $token->isUsable($this->leeway()) ? $token : $this->refresh($connection, $token);
    }

    /**
     * Replace a token. Another process may have done so already, in which case its result is reused.
     */
    public function refresh(string $connection, Token $stale): Token
    {
        $event = null;

        try {
            return $this->locked($connection, function () use ($connection, $stale, &$event): Token {
                $stored = $this->store->find($connection) ?? throw NotConnectedException::for($connection);

                if ($stored->accessToken !== $stale->accessToken && $stored->isUsable($this->leeway())) {
                    return $stored;
                }

                $credentials = $this->credentials->resolve($connection);
                $cache = $this->cache->store($this->config->get('exact-online.cache_store'));
                $rejected = 'exact-online:rejected:'.hash('sha256', "{$connection}|{$credentials->clientId}|{$credentials->clientSecret}|{$stored->refreshToken}");

                // Asking again gives the same answer, and Exact blocks an app that keeps causing errors.
                if (is_array($previous = $cache->get($rejected))) {
                    throw $previous['lost']
                        ? new AuthorizationLostException($previous['message'])
                        : new TokenRequestException($previous['message'], $previous['status'], $previous['error']);
                }

                try {
                    $token = $this->oauth->refresh($credentials, $stored);
                } catch (AuthorizationLostException $exception) {
                    $cache->put($rejected, ['lost' => true, 'message' => $exception->getMessage()], 86400);
                    $event = new AuthorizationLost($connection, $exception->getMessage());

                    throw $exception;
                } catch (TokenRequestException $exception) {
                    if ($exception->isTooEarly() && $stored->isUsable()) {
                        return $stored;
                    }

                    if (! $exception->isTooEarly() && in_array($exception->status, [400, 401, 403], true)) {
                        $cache->put($rejected, ['lost' => false, 'message' => $exception->getMessage(), 'status' => $exception->status, 'error' => $exception->error], 600);
                    }

                    throw $exception;
                }

                $this->store->save($connection, $token);
                $event = new TokenRefreshed($connection, $token->expiresAt);

                return $token;
            });
        } finally {
            // After the lock is gone, because a listener may well disconnect or switch division.
            if ($event !== null) {
                $this->events->dispatch($event);
            }
        }
    }

    /**
     * Save the tokens of a new authorisation, after any refresh of the old ones that is still running. The division
     * stays as it was unless the token names one, so that reconnecting does not move bookings elsewhere.
     */
    public function store(string $connection, Token $token): void
    {
        try {
            $this->locked($connection, fn () => $this->store->save($connection, $token->withDivision($token->division ?? $this->readable($connection)?->division)));
        } catch (ConnectionFailedException) {
            // The code that gave these tokens works once, so rather risk the race than lose them.
            $this->store->save($connection, $token);
        }
    }

    /**
     * Drop the tokens, making sure that a running refresh does not bring them back.
     */
    public function forget(string $connection): ?Token
    {
        return $this->locked($connection, function () use ($connection): ?Token {
            $token = $this->readable($connection);
            $this->store->forget($connection);

            return $token;
        });
    }

    /**
     * The stored token, or null when it is missing or was encrypted with another key.
     */
    public function readable(string $connection): ?Token
    {
        try {
            return $this->store->find($connection);
        } catch (ConfigurationException|DecryptException) {
            return null;
        }
    }

    /**
     * Under the same lock as a refresh, so that neither overwrites the other.
     */
    public function useDivision(string $connection, int $division): void
    {
        $this->locked($connection, function () use ($connection, $division): void {
            $token = $this->store->find($connection) ?? throw NotConnectedException::for($connection);
            $this->store->save($connection, $token->withDivision($division));
        });
    }

    /**
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    private function locked(string $connection, callable $callback): mixed
    {
        // The lock has to outlive the slowest possible token request.
        $seconds = (int) $this->config->get('exact-online.http.timeout', 30)
            + (int) $this->config->get('exact-online.http.connect_timeout', 5) + 10;
        $lock = $this->locks()->lock("exact-online:refresh:{$connection}", $seconds);

        try {
            $lock->block($seconds + 5);
        } catch (LockTimeoutException $exception) {
            throw new ConnectionFailedException("Timed out waiting for the token refresh of connection [{$connection}].", previous: $exception);
        }

        try {
            return $callback();
        } finally {
            $lock->release();
        }
    }

    /**
     * Exact refuses a refresh in the first 9.5 minutes of a 10 minute token, so stay below 30 seconds.
     */
    private function leeway(): int
    {
        return min(29, max(0, (int) $this->config->get('exact-online.token_leeway', 15)));
    }

    private function locks(): LockProvider
    {
        $store = $this->cache->store($this->config->get('exact-online.cache_store'))->getStore();

        return $store instanceof LockProvider
            ? $store
            : throw new ConfigurationException('The Exact Online cache store must support atomic locks (redis, database, memcached, dynamodb, file or array).');
    }
}
