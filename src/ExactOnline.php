<?php

declare(strict_types=1);

namespace Pdik\ExactOnline;

use Closure;
use Illuminate\Contracts\Config\Repository;
use Pdik\ExactOnline\Auth\OAuthClient;
use Pdik\ExactOnline\Auth\Token;
use Pdik\ExactOnline\Auth\TokenManager;
use Pdik\ExactOnline\Contracts\CredentialsResolver;
use Pdik\ExactOnline\Contracts\TokenStore;
use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\Entities\EntityMap;
use Pdik\ExactOnline\Events\ConnectionAuthorized;
use Pdik\ExactOnline\Events\ConnectionDisconnected;
use Pdik\ExactOnline\Events\ExactEvent;
use Pdik\ExactOnline\Http\CallGuard;
use Pdik\ExactOnline\Http\ExactClient;
use Pdik\ExactOnline\Support\EventDispatcher;
use Pdik\ExactOnline\Testing\ExactOnlineFake;
use Pdik\ExactOnline\Webhooks\WebhookHandler;

/**
 * Entry point. A connection is any string that names one set of tokens: "default", a user id, a tenant key.
 *
 * Calls to services go to the default connection, so ExactOnline::crm() equals ExactOnline::client()->crm().
 *
 * @mixin ExactClient
 */
final readonly class ExactOnline
{
    public function client(?string $connection = null): ExactClient
    {
        // Resolved per call, so that stores bound per tenant or request are never kept around.
        return new ExactClient(
            $connection ?? $this->defaultConnection(),
            null,
            app('exact-online.http'),
            app()->make(TokenManager::class),
            app()->make(CredentialsResolver::class),
            app()->make(CallGuard::class),
            app()->make(EventDispatcher::class),
            app()->make(Repository::class),
            app()->make(EntityMap::class),
        );
    }

    /**
     * Where to send the user. Keep the state, and compare it in the callback.
     */
    public function authorizationUrl(string $state, ?string $connection = null, bool $forceLogin = false): string
    {
        $connection ??= $this->defaultConnection();

        return app()->make(OAuthClient::class)
            ->authorizationUrl(app()->make(CredentialsResolver::class)->resolve($connection), $state, $forceLogin);
    }

    /**
     * Trade the code from the callback for tokens and store them.
     *
     * @param  int|null  $division  Defaults to the division this connection had, or else the one the user last worked in.
     */
    public function authorize(string $code, ?string $connection = null, ?int $division = null): Token
    {
        $connection ??= $this->defaultConnection();
        $tokens = app()->make(TokenManager::class);
        $token = app()->make(OAuthClient::class)
            ->exchange(app()->make(CredentialsResolver::class)->resolve($connection), $code)
            ->withDivision($division);

        // Store first: a code works once, so nothing after this may lose the tokens.
        $tokens->store($connection, $token);

        if (app()->make(TokenStore::class)->find($connection)?->division === null) {
            $this->useDivision((int) $this->client($connection)->user()->CurrentDivision, $connection);
        }

        $token = app()->make(TokenStore::class)->find($connection) ?? $token;
        app()->make(EventDispatcher::class)->dispatch(new ConnectionAuthorized($connection, $token->division));

        return $token;
    }

    public function isConnected(?string $connection = null): bool
    {
        return app()->make(TokenManager::class)->readable($connection ?? $this->defaultConnection()) !== null;
    }

    /**
     * Change the default division of a connection.
     */
    public function useDivision(int $division, ?string $connection = null): void
    {
        app()->make(TokenManager::class)->useDivision($connection ?? $this->defaultConnection(), $division);
    }

    /**
     * Forget the tokens. Remove webhook subscriptions first with client()->webhookSubscriptions()->unsubscribeAll().
     */
    public function disconnect(?string $connection = null): void
    {
        $connection ??= $this->defaultConnection();
        $division = app()->make(TokenManager::class)->forget($connection)?->division;
        app()->make(EventDispatcher::class)->dispatch(new ConnectionDisconnected($connection, $division));
    }

    /**
     * Replace the access token if it is about to expire. Exact drops connections that go 30 days without this.
     */
    public function keepAlive(?string $connection = null): Token
    {
        return app()->make(TokenManager::class)->current($connection ?? $this->defaultConnection());
    }

    public function webhooks(): WebhookHandler
    {
        return app()->make(WebhookHandler::class);
    }

    /**
     * Fire your own event instead of a package event, or none at all (false).
     *
     * @param  class-string<ExactEvent>  $event
     * @param  class-string|Closure(ExactEvent): ?object|false  $replacement
     */
    public function replaceEvent(string $event, string|Closure|false $replacement): void
    {
        app()->make(EventDispatcher::class)->replace($event, $replacement);
    }

    /**
     * Hydrate records into your own subclass of a generated entity.
     *
     * @param  class-string<Entity>  $entity
     * @param  class-string<Entity>  $replacement
     */
    public function useEntity(string $entity, string $replacement): void
    {
        app()->make(EntityMap::class)->use($entity, $replacement);
    }

    /**
     * Swap Exact Online for a scripted stand-in. No request leaves the test.
     */
    public function fake(int $division = 123456): ExactOnlineFake
    {
        return new ExactOnlineFake(app(), $division, $this->defaultConnection());
    }

    /**
     * @param  array<array-key, mixed>  $arguments
     */
    public function __call(string $method, array $arguments): mixed
    {
        return $this->client()->{$method}(...$arguments);
    }

    private function defaultConnection(): string
    {
        return (string) app()->make(Repository::class)->get('exact-online.default', 'default');
    }
}
