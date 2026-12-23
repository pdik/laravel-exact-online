<?php

declare(strict_types=1);

use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use Illuminate\Database\Migrations\MigrationRepositoryInterface;
use Illuminate\Database\Migrations\Migrator;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Application;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Pdik\ExactOnline\Auth\Credentials;
use Pdik\ExactOnline\Auth\Stores\DatabaseTokenStore;
use Pdik\ExactOnline\Contracts\CredentialsResolver;
use Pdik\ExactOnline\Contracts\CursorStore;
use Pdik\ExactOnline\Contracts\ResolvesConnections;
use Pdik\ExactOnline\Contracts\SettingsStore;
use Pdik\ExactOnline\Contracts\TokenStore;
use Pdik\ExactOnline\ExactOnlineServiceProvider;
use Pdik\ExactOnline\Exceptions\ConfigurationException;
use Pdik\ExactOnline\Facades\ExactOnline;
use Pdik\ExactOnline\Models\ExactConnection;
use Pdik\ExactOnline\Settings\SettingsCredentialsResolver;
use Pdik\ExactOnline\Settings\SettingsCursorStore;
use Pdik\ExactOnline\Settings\SettingsTokenStore;

beforeEach(function () {
    config([
        'exact-online.token_store' => SettingsTokenStore::class,
        'exact-online.cursor_store' => SettingsCursorStore::class,
        'exact-online.credentials_resolver' => SettingsCredentialsResolver::class,
    ]);
});

function settingsTable(array $settings = [], bool $json = false): void
{
    config(['exact-online.settings' => $settings]);
    Schema::dropIfExists('app_options');
    Schema::create('app_options', function (Blueprint $table) use ($settings, $json) {
        $table->id();
        $table->string($settings['key'] ?? 'key');
        $json ? $table->json($settings['value'] ?? 'value') : $table->text($settings['value'] ?? 'value');
        isset($settings['attributes']) ? $table->string('group') : null;
        ($settings['timestamps'] ?? true) ? $table->timestamps() : null;
    });
}

afterEach(fn () => Schema::dropIfExists('app_options'));

it('keeps everything in a settings table', function (array $settings, bool $json) {
    settingsTable(['table' => 'app_options'] + $settings, $json);
    $this->connect('tenant-7', expiresIn: -5, division: 100);
    $this->connect('tenant_8', division: 100);
    $this->connect('x:1', division: 101);
    Http::fake([
        '*/api/oauth2/token' => Http::response(['access_token' => 'new', 'refresh_token' => 'new-refresh', 'expires_in' => '600']),
        '*' => Http::response(rows([])),
    ]);

    ExactOnline::client('tenant-7')->crm()->accounts()->get();

    Http::assertSent(fn (Request $request) => $request->hasHeader('Authorization', 'Bearer new'));
    expect(app(TokenStore::class)->find('tenant-7'))->refreshToken->toBe('new-refresh')->division->toBe(100)
        ->and(app(TokenStore::class)->find('tenant-7')->expiresAt->equalTo(now()->addMinutes(10)))->toBeTrue()
        ->and(app(ResolvesConnections::class)->connectionsForDivision(100))->toBe(['tenant-7', 'tenant_8'])
        ->and(app(ResolvesConnections::class)->connectionsForDivision(101))->toBe(['x:1'])
        ->and(DB::table('app_options')->count())->toBe(3)
        ->and(DB::table('app_options')->get()->toJson())->not->toContain('new-refresh')
        ->and(ExactConnection::query()->count())->toBe(0);

    ExactOnline::disconnect('tenant-7');
    expect(ExactOnline::isConnected('tenant-7'))->toBeFalse()
        ->and(DB::table('app_options')->count())->toBe(2);
})->with([
    'plain' => [[], false],
    'other columns' => [['key' => 'option_name', 'value' => 'option_value', 'timestamps' => false, 'attributes' => ['group' => 'exact']], false],
    'json' => [['json' => true], true],
]);

it('leaves rows of other groups alone', function () {
    settingsTable(['table' => 'app_options', 'attributes' => ['group' => 'exact']]);
    $row = ['key' => 'exact-online:token:default', 'value' => 'x', 'group' => 'other'];
    DB::table('app_options')->insert($row);

    expect(ExactOnline::isConnected())->toBeFalse();
    $this->connect();
    ExactOnline::disconnect();

    expect(DB::table('app_options')->get(array_keys($row))->map(fn ($found) => (array) $found)->all())->toBe([$row]);
});

it('resets only the cursors of one connection and division', function () {
    settingsTable(['table' => 'app_options']);
    $cursors = app(CursorStore::class);
    foreach ([['a', 1], ['a', 10], ['a:1', 1], ['b', 1]] as [$connection, $division]) {
        $cursors->put($connection, $division, 'sync/CRM/Accounts', 5);
    }
    $cursors->put('a', 1, 'other', 6);
    $cursors->put('a', 1, 'other', 7);

    expect($cursors->get('a', 1, 'other'))->toBe(7);
    $cursors->reset('a', 1, 'other');
    expect($cursors->get('a', 1, 'other'))->toBeNull()->and($cursors->get('a', 1, 'sync/CRM/Accounts'))->toBe(5);
    $cursors->reset('a', 1);

    expect($cursors->get('a', 1, 'sync/CRM/Accounts'))->toBeNull()
        ->and($cursors->get('a', 10, 'sync/CRM/Accounts'))->toBe(5)
        ->and($cursors->get('a:1', 1, 'sync/CRM/Accounts'))->toBe(5)
        ->and($cursors->get('b', 1, 'sync/CRM/Accounts'))->toBe(5);
});

it('gives a connection its own app registration', function () {
    settingsTable(['table' => 'app_options']);
    $resolver = app(SettingsCredentialsResolver::class);
    $resolver->save('tenant-7', $own = new Credentials('own', 'own-secret', 'https://app.test/own', ['hook'], 'https://start.exactonline.be'));

    expect(app(CredentialsResolver::class)->resolve('tenant-7'))->toEqual($own)
        ->and(app(CredentialsResolver::class)->resolve('other')->clientId)->toBe('client')
        ->and(DB::table('app_options')->value('value'))->not->toContain('own-secret')
        ->and(ExactOnline::authorizationUrl('state', 'tenant-7'))->toStartWith('https://start.exactonline.be/');

    $resolver->forget('tenant-7');
    expect($resolver->resolve('tenant-7')->clientId)->toBe('client');
});

it('explains and recovers from unreadable tokens', function (string $value) {
    settingsTable(['table' => 'app_options']);
    $this->connect();
    DB::table('app_options')->update(['value' => $value]);

    expect(fn () => ExactOnline::keepAlive())->toThrow(ConfigurationException::class, 'APP_KEY')
        ->and(ExactOnline::isConnected())->toBeFalse();
    $this->connect();
    expect(ExactOnline::isConnected())->toBeTrue();
})->with(['truncated' => '{"division":100,"tok', 'other key' => '{"division":100,"tokens":"garbage"}']);

it('takes your own settings store', function () {
    $store = new class implements SettingsStore
    {
        /** @var array<string, string> */
        public array $values = [];

        public function get(string $key): ?string
        {
            return $this->values[$key] ?? null;
        }

        public function put(string $key, string $value): void
        {
            $this->values[$key] = $value;
        }

        public function forget(string $key): void
        {
            unset($this->values[$key]);
        }

        public function startingWith(string $prefix): array
        {
            return array_filter($this->values, fn (string $key) => str_starts_with($key, $prefix), ARRAY_FILTER_USE_KEY);
        }
    };
    app()->instance($store::class, $store);
    config(['exact-online.settings_store' => $store::class]);
    $this->connect();

    expect(ExactOnline::isConnected())->toBeTrue()
        ->and(array_keys($store->values))->toBe(['exact-online:token:default']);
});

it('renames the tables of the default stores', function () {
    config(['exact-online.token_store' => DatabaseTokenStore::class, 'exact-online.tables.connections' => 'my_connections']);
    $migration = require __DIR__.'/../../database/migrations/2026_01_01_000000_create_exact_online_connections_table.php';
    $migration->up();
    $this->connect();

    expect(DB::table('my_connections')->count())->toBe(1)->and(ExactOnline::isConnected())->toBeTrue();
    $migration->down();
    expect(Schema::hasTable('my_connections'))->toBeFalse()->and(Schema::hasTable('exact_online_connections'))->toBeTrue();
});

it('only loads migrations for tables in use', function (string $tokens, array $expected) {
    $app = new Application(base_path());
    Container::setInstance($this->app);
    $app->instance('config', new Repository(['exact-online' => ['token_store' => $tokens, 'cursor_store' => SettingsCursorStore::class]]));
    $app->instance('files', new Filesystem);
    $app->singleton('migrator', fn () => new Migrator(Mockery::mock(MigrationRepositoryInterface::class), app('db'), new Filesystem));
    $provider = new ExactOnlineServiceProvider($app);
    $provider->register();
    $provider->boot();

    expect(array_map(basename(...), $app->make('migrator')->paths()))->toBe($expected);
})->with([
    [SettingsTokenStore::class, []],
    [DatabaseTokenStore::class, ['2026_01_01_000000_create_exact_online_connections_table.php']],
]);
