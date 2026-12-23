<?php

declare(strict_types=1);

use Pdik\ExactOnline\Auth\ConfigCredentialsResolver;
use Pdik\ExactOnline\Auth\Stores\DatabaseTokenStore;
use Pdik\ExactOnline\Settings\DatabaseSettings;
use Pdik\ExactOnline\Sync\DatabaseCursorStore;

return [

    /*
    |--------------------------------------------------------------------------
    | App registration
    |--------------------------------------------------------------------------
    |
    | An app belongs to the country site it was registered on: nl, be, de, fr, es, uk or us. The redirect URI
    | has to be https and equal to the registered one.
    |
    */

    'region' => env('EXACT_ONLINE_REGION', 'nl'),
    'base_url' => env('EXACT_ONLINE_BASE_URL'),
    'client_id' => env('EXACT_ONLINE_CLIENT_ID'),
    'client_secret' => env('EXACT_ONLINE_CLIENT_SECRET'),
    'redirect_uri' => env('EXACT_ONLINE_REDIRECT_URI'),

    // The connection used when you do not name one.
    'default' => env('EXACT_ONLINE_CONNECTION', 'default'),

    /*
    |--------------------------------------------------------------------------
    | Storage
    |--------------------------------------------------------------------------
    |
    | By default tokens and sync cursors get tables of their own, and the app registration comes from this file.
    | To use a key/value table of your app instead, pick the classes from Pdik\ExactOnline\Settings:
    | SettingsTokenStore, SettingsCursorStore and SettingsCredentialsResolver. Or write your own. Migrations
    | only load for the default stores. The cache store has to support atomic locks and be shared by all servers;
    | null is your default store.
    |
    */

    'token_store' => DatabaseTokenStore::class,
    'cursor_store' => DatabaseCursorStore::class,
    'credentials_resolver' => ConfigCredentialsResolver::class,
    'load_migrations' => true,

    // Names for the tables of the default stores. Change them before migrating.
    'tables' => [
        'connections' => 'exact_online_connections',
        'sync_cursors' => 'exact_online_sync_cursors',
    ],

    // Your key/value table, for the Settings classes. If a table and columns cannot describe it, set settings_store to
    // your own implementation of Contracts\SettingsStore.
    'settings_store' => DatabaseSettings::class,
    'settings' => [
        'connection' => null,
        'table' => 'settings',
        'key' => 'key',
        'value' => 'value',         // a text column: tokens take thousands of characters
        'attributes' => [],         // fixed values of other columns, such as ['group' => 'exact-online']
        'timestamps' => true,       // has created_at and updated_at
        'json' => false,            // the value column is of type json
        'prefix' => 'exact-online', // keys look like exact-online:token:default
    ],

    // Database connection for the tokens; null is your default. During a transaction the store opens a separate one
    // with the same settings, so that a rollback cannot undo a token refresh (not possible on SQLite).
    'token_connection' => null,

    'cache_store' => env('EXACT_ONLINE_CACHE_STORE'),

    // Seconds before expiry to replace an access token. Exact refuses anything from 30 up.
    'token_leeway' => 15,

    // Exact returns local time without saying so.
    'timezone' => 'Europe/Amsterdam',

    /*
    |--------------------------------------------------------------------------
    | Requests
    |--------------------------------------------------------------------------
    |
    | Only GET requests are retried. `validate` checks payloads against the API reference before sending them.
    |
    */

    'validate' => true,

    'http' => [
        'timeout' => 30,
        'connect_timeout' => 5,
        'retries' => 2,
    ],

    /*
    |--------------------------------------------------------------------------
    | Fair use
    |--------------------------------------------------------------------------
    |
    | Exact allows a number of calls per minute and per day for each app and division, forbids parallel calls, and
    | blocks an app after 10 errors on one endpoint within an hour.
    |
    | max_wait: how many seconds a call may sleep for the minute budget. Beyond that it throws a
    | RateLimitedException, which the ReleaseWhenThrottled job middleware turns into a delayed retry.
    |
    | sequential_wait: how many seconds a call waits for its turn when others are calling the same division. Each
    | retry waits again, so for web requests that must not hang, lower both of these and http.retries.
    |
    */

    'limits' => [
        'max_wait' => 60,
        'errors_per_hour' => 8,
        'sequential' => true,
        'sequential_wait' => 60,
    ],

    /*
    |--------------------------------------------------------------------------
    | OAuth routes
    |--------------------------------------------------------------------------
    |
    | Off by default. When on, `{prefix}/connect` and `{prefix}/callback` connect the default connection. Whoever
    | passes the middleware can link your app to their administration, so restrict it to administrators.
    |
    */

    'oauth' => [
        'enabled' => false,
        'prefix' => 'exact-online',
        'middleware' => ['web', 'auth'],
        'redirect_to' => '/',
    ],

    /*
    |--------------------------------------------------------------------------
    | Webhooks
    |--------------------------------------------------------------------------
    |
    | When enabled, POST {path}/{connection?} receives webhooks. The secret is shown with your app registration
    | and is not the client secret. Fill previous_secret while rotating.
    |
    | events: your own events per topic, per "Topic.Action" or for "*". They are constructed with the
    | WebhookReceived event, for example 'SalesInvoices' => [App\Events\InvoiceChanged::class].
    |
    */

    'webhooks' => [
        'enabled' => env('EXACT_ONLINE_WEBHOOKS', false),
        'path' => 'exact-online/webhook',
        'middleware' => [],
        'callback_url' => env('EXACT_ONLINE_WEBHOOK_URL'),
        'secret' => env('EXACT_ONLINE_WEBHOOK_SECRET'),
        'previous_secret' => env('EXACT_ONLINE_WEBHOOK_PREVIOUS_SECRET'),
        'topics' => [],
        'events' => [],
        'queue_connection' => null,
        'queue' => null,
    ],

    // What `php artisan exact-online:sync` reads: Entities\Sync classes, or class => [properties].
    'sync' => [],

    /*
    |--------------------------------------------------------------------------
    | Customisation
    |--------------------------------------------------------------------------
    |
    | events: package event => your class, constructed with the original event, or false to silence it.
    | entities: generated entity => your subclass.
    |
    */

    'events' => [],
    'entities' => [],

];
