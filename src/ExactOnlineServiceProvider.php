<?php

declare(strict_types=1);

namespace Pdik\ExactOnline;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\ServiceProvider;
use Pdik\ExactOnline\Auth\ConfigCredentialsResolver;
use Pdik\ExactOnline\Auth\OAuthClient;
use Pdik\ExactOnline\Auth\Stores\DatabaseTokenStore;
use Pdik\ExactOnline\Contracts\CredentialsResolver;
use Pdik\ExactOnline\Contracts\CursorStore;
use Pdik\ExactOnline\Contracts\ResolvesConnections;
use Pdik\ExactOnline\Contracts\SettingsStore;
use Pdik\ExactOnline\Contracts\TokenStore;
use Pdik\ExactOnline\Entities\EntityMap;
use Pdik\ExactOnline\Settings\DatabaseSettings;
use Pdik\ExactOnline\Support\EventDispatcher;
use Pdik\ExactOnline\Sync\DatabaseCursorStore;
use Pdik\ExactOnline\Webhooks\WebhookHandler;

final class ExactOnlineServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/exact-online.php', 'exact-online');

        // The fake swaps this for a client of its own, apart from any Http::fake() of the app.
        $this->app->bind('exact-online.http', fn (Application $app): Factory => $app->make(Factory::class));
        $this->app->when(OAuthClient::class)->needs(Factory::class)->give('exact-online.http');

        // These only hold customisations made at boot, never anything of a tenant or request.
        $this->app->singleton(ExactOnline::class);
        $this->app->singleton(EventDispatcher::class);
        $this->app->singleton(EntityMap::class);
        $this->app->singleton(WebhookHandler::class);

        $configured = fn (string $key, string $default): \Closure => fn (Application $app): object => $app->make($app->make('config')->get("exact-online.{$key}") ?? $default);

        $this->app->bindIf(TokenStore::class, $configured('token_store', DatabaseTokenStore::class));
        $this->app->bindIf(CursorStore::class, $configured('cursor_store', DatabaseCursorStore::class));
        $this->app->bindIf(CredentialsResolver::class, $configured('credentials_resolver', ConfigCredentialsResolver::class));

        $this->app->bindIf(SettingsStore::class, $configured('settings_store', DatabaseSettings::class));

        // A token store that knows its divisions also finds the connection for a webhook.
        $this->app->bindIf(ResolvesConnections::class, function (Application $app): ResolvesConnections {
            $store = $app->make(TokenStore::class);

            return $store instanceof ResolvesConnections ? $store : new class implements ResolvesConnections
            {
                public function connectionsForDivision(int $division): array
                {
                    return [];
                }
            };
        });
    }

    public function boot(): void
    {
        $config = $this->app->make('config');

        if ($config->get('exact-online.webhooks.enabled')) {
            $this->loadRoutesFrom(__DIR__.'/../routes/webhooks.php');
        }

        if ($config->get('exact-online.oauth.enabled')) {
            $this->loadRoutesFrom(__DIR__.'/../routes/oauth.php');
        }

        if (! $this->app->runningInConsole()) {
            return;
        }

        if ($config->get('exact-online.load_migrations', true)) {
            // Only the tables that are used.
            $this->loadMigrationsFrom(array_keys(array_filter([
                __DIR__.'/../database/migrations/2026_01_01_000000_create_exact_online_connections_table.php' => ($config->get('exact-online.token_store') ?? DatabaseTokenStore::class) === DatabaseTokenStore::class,
                __DIR__.'/../database/migrations/2026_01_01_000001_create_exact_online_sync_cursors_table.php' => ($config->get('exact-online.cursor_store') ?? DatabaseCursorStore::class) === DatabaseCursorStore::class,
            ])));
        }

        $this->publishes([__DIR__.'/../config/exact-online.php' => $this->app->configPath('exact-online.php')], 'exact-online-config');
        // Keeps the file name, so a published copy replaces the original instead of running next to it.
        $this->publishes([__DIR__.'/../database/migrations' => $this->app->databasePath('migrations')], 'exact-online-migrations');

        $this->commands([
            Console\DivisionsCommand::class,
            Console\KeepAliveCommand::class,
            Console\SyncCommand::class,
            Console\WebhooksCommand::class,
        ]);
    }
}
