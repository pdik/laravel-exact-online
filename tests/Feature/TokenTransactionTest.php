<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Pdik\ExactOnline\Auth\Stores\DatabaseTokenStore;
use Pdik\ExactOnline\Contracts\CursorStore;
use Pdik\ExactOnline\Exceptions\RequestRejectedException;
use Pdik\ExactOnline\Facades\ExactOnline;
use Pdik\ExactOnline\Settings\SettingsCursorStore;
use Pdik\ExactOnline\Settings\SettingsTokenStore;

/*
 * SQLite cannot show this, so it takes a MySQL or MariaDB server: DB_CONNECTION=mysql DB_DATABASE=... vendor/bin/pest
 */
beforeEach(function () {
    if (! in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
        $this->markTestSkipped('Needs MySQL or MariaDB.');
    }

    // Leave the transaction of RefreshDatabase, and the exception the store makes for tests.
    DB::rollBack();
    app()['env'] = 'production';
});

afterEach(function () {
    app()['env'] = 'testing';

    if (DB::connection()->getDriverName() !== 'sqlite') {
        DB::table('exact_online_connections')->delete();
        DB::beginTransaction();
    }
});

it('keeps a refreshed token when the transaction around it rolls back', function () {
    $this->connect(expiresIn: 5);
    Http::fake([
        '*/api/oauth2/token' => Http::response(['access_token' => 'access-new', 'refresh_token' => 'refresh-new', 'expires_in' => '600']),
        '*' => Http::response(exactError('Nope'), 500),
    ]);

    expect(fn () => DB::transaction(function () {
        DB::table('exact_online_connections')->count(); // takes the snapshot
        ExactOnline::crm()->accounts()->create(['Name' => 'x']);
    }))->toThrow(RequestRejectedException::class);

    expect(app(DatabaseTokenStore::class)->find('default')->refreshToken)->toBe('refresh-new')
        ->and(array_keys(DB::getConnections()))->not->toContain('exact-online-tokens');
});

it('sees tokens that others saved after the transaction began', function () {
    $this->connect();

    DB::transaction(function () {
        expect(DB::table('exact_online_connections')->count())->toBe(1);
        $this->connect('other');

        expect(DB::table('exact_online_connections')->count())->toBe(1)
            ->and(ExactOnline::isConnected('other'))->toBeTrue();
    });
});

it('does not let the server touch the expiry when only the division changes', function () {
    $this->connect();
    $this->travel(1)->minutes();
    ExactOnline::useDivision(5);

    expect(app(DatabaseTokenStore::class)->find('default')->expiresAt->toDateTimeString())->toBe('2026-06-15 12:10:00');
});

it('leaves the transaction alone on persistent connections', function () {
    $name = DB::getDefaultConnection();
    config(["database.connections.{$name}.options" => [PDO::ATTR_PERSISTENT => true]]);
    DB::purge();
    $this->connect('first');

    DB::transaction(function () {
        $this->connect('second');
        DB::table('exact_online_sync_cursors')->insert(['connection' => 'x', 'division' => 1, 'stream' => 'x', 'timestamp' => 1]);
        ExactOnline::isConnected();
        DB::table('exact_online_sync_cursors')->insert(['connection' => 'y', 'division' => 1, 'stream' => 'y', 'timestamp' => 1]);
    });

    expect(DB::table('exact_online_sync_cursors')->count())->toBe(2);
    DB::table('exact_online_sync_cursors')->delete();
});

it('keeps tokens but not cursors in a settings table when the transaction rolls back', function () {
    config(['exact-online.token_store' => SettingsTokenStore::class, 'exact-online.cursor_store' => SettingsCursorStore::class, 'exact-online.settings.table' => 'app_options']);
    Schema::create('app_options', function (Blueprint $table) {
        $table->string('key')->unique();
        $table->text('value');
        $table->timestamps();
    });

    try {
        DB::beginTransaction();
        DB::table('app_options')->count();
        $this->connect();
        app(CursorStore::class)->put('default', 1, 'x', 5);
        DB::rollBack();

        expect(ExactOnline::isConnected())->toBeTrue()
            ->and(app(CursorStore::class)->get('default', 1, 'x'))->toBeNull();
    } finally {
        Schema::drop('app_options');
    }
});
