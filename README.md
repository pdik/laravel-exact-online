# Laravel Exact Online

A typed Laravel SDK for the [Exact Online REST API](https://start.exactonline.nl/docs/HlpRestAPIResources.aspx): OAuth,
queries, writes, webhooks, incremental sync and events you can replace with your own.

- **436 of the 437 documented endpoints** as typed entities, generated from Exact's reference, so your IDE completes them.
- **Mistakes caught before they cost a call**: unknown properties, unsupported filters and missing mandatory fields.
- **Safe token rotation** across workers and servers, encrypted at rest.
- **Fair use built in**: minute and daily budgets, no parallel calls, and a stop before Exact blocks your app for errors.
- **No accidental double bookings**: a create is never repeated when its outcome is unknown.
- **Any number of connections and divisions**, with nothing kept in memory between requests.

Requires PHP 8.3+ and Laravel 12 or 13. Coming from version 1? See [UPGRADE.md](UPGRADE.md).

## Install

Until the package is on Packagist, add the repository first:

```shell
composer config repositories.exact-online vcs https://github.com/pdik/laravel-exact-online
composer require pdik/laravel-exact-online
php artisan migrate
php artisan vendor:publish --tag=exact-online-config   # optional
```

Register an app in the [Exact App Center](https://apps.exactonline.com) and add its details:

```dotenv
EXACT_ONLINE_REGION=nl            # nl, be, de, fr, es, uk or us: the site the app was registered on
EXACT_ONLINE_CLIENT_ID=
EXACT_ONLINE_CLIENT_SECRET=
EXACT_ONLINE_REDIRECT_URI=https://your-app.test/exact-online/callback
```

The cache store must support locks and be shared by all your servers. Redis is the best fit. With the database store, give
it a connection of its own (`DB_CACHE_CONNECTION` and `DB_CACHE_LOCK_CONNECTION`, naming a second connection with the same
settings) if you ever call Exact inside a transaction: otherwise a rollback undoes the limit counters, and other workers
wait for your commit.

## Connect

For a single administration, set `oauth.enabled` to `true` in the config and visit `/exact-online/connect`. The route
sits behind `web` and `auth`; restrict it further, because whoever reaches it can link your app to their administration.

To connect several, use your own routes and name each connection:

```php
Route::get('exact/connect', function (Request $request) {
    $request->session()->put('exact.state', $state = Str::random(40));

    return redirect()->away(ExactOnline::authorizationUrl($state));
});

Route::get('exact/callback', function (Request $request) {
    $expected = $request->session()->pull('exact.state');
    $state = $request->query('state');
    abort_unless(is_string($expected) && is_string($state) && hash_equals($expected, $state), 403);
    abort_unless(is_string($request->query('code')), 400);          // the user declined

    ExactOnline::authorize($request->query('code'), connection: "tenant-{$request->user()->tenant_id}");

    return to_route('dashboard');
});
```

Reconnecting keeps the division a connection had. Pass `division:` to choose another.

A refresh token lapses after 30 days without use, so keep quiet connections alive:

```php
Schedule::command('exact-online:keep-alive')->weekly();     // the default connection only

Schedule::call(function () {                               // or all of them, by name
    foreach (Tenant::whereNotNull('exact_connected_at')->pluck('id') as $id) {
        Artisan::call('exact-online:keep-alive', ['connections' => ["tenant-{$id}"]]);
    }
})->weekly();
```

## Read

```php
use Pdik\ExactOnline\Facades\ExactOnline;

$customers = ExactOnline::crm()->accounts()
    ->select('ID', 'Code', 'Name', 'Email')
    ->where('Status', 'C')
    ->where('Modified', '>=', now()->subWeek())
    ->orderBy('Name')
    ->get();                                  // every page, as a Collection

$customers->first()->Name;                    // typed: dates are CarbonImmutable, amounts float

ExactOnline::crm()->accounts()->find($id);    // null when it does not exist
ExactOnline::crm()->accounts()->where('Code', '1234')->first();   // padded to Exact's 18 characters for you
ExactOnline::salesOrder()->salesOrders()->with('SalesOrderLines')->limit(10)->get();

foreach (ExactOnline::bulk()->financialTransactionLines()->select('ID', 'AmountDC')->lazy() as $line) {
    // 1000 records per call, one page in memory at a time
}
```

Also available: `orWhere`, `whereIn`, `whereNull`, `whereNotNull`, `whereContains`, `whereRaw`, nested closures,
`exists`, `count`, `value` and `inLanguage`.

**Dates:** a date object is a moment, and is converted to Exact's local time (`Europe/Amsterdam`). That is right for
`Modified`, but for calendar dates such as `InvoiceDate` and `EntryDate` midnight UTC becomes 01:00 or 02:00, and the last
second of a month falls in the next one. Pass those as a string, in filters and when writing: `$date->toDateString()`.

The one endpoint without an entity is `users/UserHasRightsBulk`. For that, or anything else, use the raw calls:

```php
ExactOnline::post('users/UserHasRightsBulk', ['Items' => $items])->json('d.results');
```

## Write

```php
$invoice = ExactOnline::salesEntry()->salesEntries()->create([
    'Customer' => $accountId,
    'Journal' => '70',
    'EntryDate' => '2026-01-31',
    'YourRef' => 'INV-2026-001',
    'SalesEntryLines' => [
        ['GLAccount' => $revenueAccountId, 'AmountFC' => 100.00, 'VATCode' => '2'],
    ],
]);

$invoice->key();      // the new id, whatever the key property is called

ExactOnline::crm()->accounts()->update($id, ['Name' => 'New name']);
ExactOnline::crm()->accounts()->delete($id);

$account = ExactOnline::crm()->accounts()->find($id);
$account->City = 'Breda';
ExactOnline::crm()->accounts()->save($account);        // sends City only
```

If a create ends in an `OutcomeUnknownException`, Exact may or may not have stored it. Look for it by your own reference
before trying again.

## Divisions and connections

```php
ExactOnline::forDivision(123456)->crm()->accounts()->get();
ExactOnline::client('tenant-7')->crm()->accounts()->get();
ExactOnline::client('tenant-7')->forDivision(123456)->salesInvoice()->salesInvoices()->get();
ExactOnline::useDivision(123456, 'tenant-7');          // the new default for this connection
```

## Webhooks

Exact sends a notification with a key, not the record itself.

```dotenv
EXACT_ONLINE_WEBHOOKS=true
EXACT_ONLINE_WEBHOOK_SECRET=      # from your app registration; not the client secret
```

```php
// config/exact-online.php
'webhooks' => [
    'topics' => ['Accounts', 'SalesInvoices'],
    // ...
],
```

```shell
php artisan exact-online:webhooks sync            # subscribe; --prune removes other topics
php artisan exact-online:webhooks list
php artisan exact-online:webhooks clear           # do this before you disconnect
```

The callback has to be https and on the same domain as the redirect URI. The package answers Exact's validation call,
checks the signature, drops repeats and processes on your queue, so **run a queue worker**. There are four ways to listen:

```php
// 1. The package event
Event::listen(function (WebhookReceived $event) {
    if ($event->call->is(Topic::Accounts, Action::Update)) {
        $account = $event->entity('ID', 'Name');   // fetch it now, from the right connection and division
    }
});

// 2. A named event, wildcards included
Event::listen('exact-online.webhook.SalesInvoices.*', fn (string $name, array $payload) => ...);

// 3. A callback, for example in a service provider
ExactOnline::webhooks()->on(Topic::Items, fn (WebhookReceived $event) => ..., Action::Delete);

// 4. Your own event class, constructed with the WebhookReceived event
'events' => [                                      // under 'webhooks' in the config
    'SalesInvoices' => [App\Events\InvoiceChanged::class],
    'Accounts.Delete' => [App\Events\CustomerRemoved::class],
],
```

Good to know:

- Exact reports a new record as `Update`.
- While Exact is unavailable a job goes back to the queue, for up to a day. Other errors fail it after three times.
- Every attempt runs all listeners again, so make them safe to repeat.
- Topics reported as `blocked` were subscribed by another Exact user of the same app, possibly to another URL.
- Webhooks can get lost. Back them up with a periodic sync.
- To receive webhooks on your own route, return `ExactOnline::webhooks()->handle($request, $connection)`. Without a
  connection it is found by division, and only by the *default* division of each connection. If you use more divisions
  per connection, keep the connection in the URL or bind your own `ResolvesConnections`.

## Sync

Read only what changed since the last run. This is the cheapest way to keep a copy.

```php
// config/exact-online.php
'sync' => [
    Entities\Sync\CrmAccount::class => ['ID', 'Name', 'Email'],
    Entities\Sync\LogisticsItem::class,            // every property
],

// routes/console.php
Schedule::command('exact-online:sync')->hourly();

// A listener
Event::listen(function (RecordsChanged $event) {
    if ($event->entity === Entities\Sync\CrmAccount::class) {
        Customer::upsert($event->records->map(fn ($account) => [
            'exact_id' => $account->ID,
            'name' => $account->Name,
        ])->all(), ['exact_id']);
    }
});

Event::listen(function (RecordsDeleted $event) {
    if ($event->type === DeletedType::Accounts) {
        Customer::whereIn('exact_id', $event->keys)->delete();
    }
});
```

This takes the default connection and division. For others, schedule
`exact-online:sync tenant-7 --division=123456` for each.

The app registration needs the `organization-administration` scope besides those of the data itself: deletions and the
check for renumbered divisions depend on it.

Or without events:

```php
ExactOnline::synchronizer()->changes(Entities\Sync\CrmAccount::class, fn (Collection $page) => ...);
```

The cursor only moves after a stream is handled completely, so an error means the records come again. Do not queue those
listeners if you rely on that. The sync starts over by itself when Exact renumbers a division, or when
deletions were last read longer ago than Exact's two-month log goes back.

## Events

| Event | When |
| --- | --- |
| `ConnectionAuthorized`, `ConnectionDisconnected` | A connection was made or ended |
| `TokenRefreshed` | Tokens were rotated |
| `AuthorizationLost` | Exact no longer accepts the refresh token: ask the user to connect again |
| `ResponseReceived` | After every call, with duration and remaining budget, without business data |
| `RateLimited` | A budget is used up |
| `WebhookReceived`, `WebhookRejected` | See above |
| `SyncStarted`, `RecordsChanged`, `RecordsDeleted`, `SyncCompleted` | See above |

Replace any of them with your own class, or silence it:

```php
// config/exact-online.php
'events' => [
    AuthorizationLost::class => App\Events\AccountingDisconnected::class,   // gets the original in its constructor
    ResponseReceived::class => false,
],
```

`ExactOnline::replaceEvent()` does the same at runtime and also takes a closure.

Queue listeners of `TokenRefreshed` and `AuthorizationLost` that call Exact themselves: they fire in the middle of a call.

You can extend entities too: `'entities' => [Account::class => App\Exact\Customer::class]`.

## Limits and errors

Exact allows 60 calls a minute and 5000 a day per app and division, and blocks an app after 10 errors on one endpoint in
an hour. The client waits for the minute budget (up to `limits.max_wait` seconds), and throws a `RateLimitedException`
when the day is used up or an endpoint keeps failing. In a job, let the middleware put it back until there is room:

```php
public int $maxExceptions = 3;

public function middleware(): array { return [new ReleaseWhenThrottled]; }

public function retryUntil(): DateTimeInterface { return now()->addDay(); }
```

**Every attempt runs the whole job again.** Create one record per job, or store each key and skip what was already booked.
Keep the job's `$timeout` below the queue's `retry_after`.

In a web request that must not hang, lower `limits.max_wait`, `limits.sequential_wait` and `http.retries`.

Everything extends `ExactOnlineException`, which has `isTransient()`:

| Exception | Meaning |
| --- | --- |
| `InvalidQueryException`, `ConfigurationException` | A mistake in code or settings; nothing was sent |
| `RequestRejectedException` | Exact refused it; `$reason` says why |
| `UnauthorizedException`, `ForbiddenException`, `NotFoundException` | 401, 403, 404 |
| `NotConnectedException`, `AuthorizationLostException` | Connect (again) |
| `RateLimitedException` | Has `$retryAfter` and `$daily` |
| `ServerException`, `ConnectionFailedException` | Temporary; reads were already retried |
| `OutcomeUnknownException` | A create may or may not have succeeded |

## Storage

By default the package creates two tables, for tokens and sync cursors. Rename them under `tables` in the config.

To use a key/value settings table of your app instead, pick these classes. Migrations of tables you no longer need are
not loaded:

```php
// config/exact-online.php
'token_store' => SettingsTokenStore::class,
'cursor_store' => SettingsCursorStore::class,
'credentials_resolver' => SettingsCredentialsResolver::class,  // optional

'settings' => [
    'table' => 'options',
    'key' => 'option_name',
    'value' => 'option_value',                     // text or longer
    'attributes' => ['group' => 'exact-online'],   // other columns that must have a value
    'timestamps' => false,
],
```

Tokens and app registrations are encrypted. With `SettingsCredentialsResolver` each connection can have its own app; a
connection without one uses the config:

```php
app(SettingsCredentialsResolver::class)->save('tenant-7', new Credentials(
    clientId: $id, clientSecret: $secret, redirectUri: route('exact.callback'), webhookSecrets: [$webhookSecret],
    baseUrl: Region::Belgium->baseUrl(),
));
```

Does your table work differently, or do you use a settings package? Implement `SettingsStore` (four methods) and set it as
`settings_store`. For columns on your own model, implement `TokenStore`, as shown below.

Choose before you connect: tokens are not moved when you change this.

## Multi-tenant apps

Name connections after what owns them (`tenant-7`, a connection's UUID). To keep tokens with your own model, implement
`TokenStore`:

```php
final class TenantTokenStore implements TokenStore, ResolvesConnections
{
    public function find(string $connection): ?Token
    {
        // Always read the database: another worker may just have rotated the token.
        $row = Integration::withoutGlobalScopes()->find($connection);

        return $row?->refresh_token === null ? null : new Token(
            $row->access_token, $row->refresh_token, $row->expires_at->toImmutable(), $row->division,
        );
    }

    public function save(string $connection, Token $token): void { /* ... */ }

    public function forget(string $connection): void { /* ... */ }

    public function connectionsForDivision(int $division): array { /* for webhooks without a connection */ }
}
```

- Set it as `token_store` in the config. `cursor_store` works the same way; set `load_migrations` to `false` if you
  bind them in the container instead of the config.
- Encrypt the tokens, and read and write them outside any transaction of the caller: after a rollback you would be left
  with a refresh token that Exact has already revoked. `Support\OutsideTransaction` does this for you, as it does for
  the default store: it hands your callback the name of a separate database connection while a transaction is open
  (except on SQLite and in tests).

  ```php
  public function save(string $connection, Token $token): void
  {
      $this->outsideTransaction->run(null, fn (?string $database) => Integration::on($database)->...);
  }
  ```
- Tenants with their own app or country site: use `SettingsCredentialsResolver` or implement `CredentialsResolver`.
- The built-in webhook URL names one connection. Exact allows one subscription per topic, app and division, so when two
  tenants share a division, subscribe with a URL without a connection:
  `EXACT_ONLINE_WEBHOOK_URL=https://your-app.test/exact-online/webhook`. Both then get the event. That URL is checked
  with the webhook secret of the default connection, so tenants with an app of their own need their name in the URL.
- `$event->connection` tells queued listeners which tenant to switch to.

## Testing

```php
$exact = ExactOnline::fake()
    ->returns(Account::class, [['ID' => $id, 'Name' => 'Acme']])
    ->fails(Item::class, 500, 'Something is wrong')
    ->fails(SalesEntry::class, 400, 'Period is closed', when: fn (array $body) => $body['YourRef'] === 'INV-2');

// run your code

$exact->assertSent('POST', SalesEntry::class, fn (array $body) => $body['Journal'] === '70');
$this->call('POST', '/exact-online/webhook/default', content: $exact->webhook(Topic::Accounts, $id))->assertOk();
```

Created records get a new key of their own, unless `returns()` or the payload has one. These calls stay out of `Http::fake()` and `Http::assertSent()`. The real client runs underneath, so a wrong property name fails your test instead of production.

## What it does not do

- Exact's XML API, which Exact is phasing out.
- Real-time data: most webhooks arrive with a delay.

This version was built from Exact's documentation and tested against simulated responses, **not yet against a live
administration**. Try your flows in a test administration first.

## Contributing

```shell
composer test && composer analyse && composer format
composer schema && composer generate      # refresh the endpoints from Exact's reference
```

Everything in `src/Entities/*/`, `src/Services` and `src/Concerns/HasServices.php` is generated; change
`tools/generate.php` instead. Report vulnerabilities privately through the repository's Security tab.

## Credits

Version 1 was written by [Adam van Dongen](https://github.com/websmurf) and Joshua de Gier
([PendoNL/laravel-exact-online](https://github.com/PendoNL/laravel-exact-online)), on top of
[picqer/exact-php-client](https://github.com/picqer/exact-php-client).

MIT, see [LICENSE](LICENSE).
