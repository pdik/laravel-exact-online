<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Tests;

use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use Orchestra\Testbench\TestCase as Orchestra;
use Pdik\ExactOnline\Auth\Token;
use Pdik\ExactOnline\Contracts\TokenStore;
use Pdik\ExactOnline\ExactOnlineServiceProvider;

abstract class TestCase extends Orchestra
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        CarbonImmutable::setTestNow('2026-06-15 12:00:00');
        Carbon::setTestNow('2026-06-15 12:00:00');
        Http::preventStrayRequests();
        Sleep::fake();
    }

    protected function getPackageProviders($app): array
    {
        return [ExactOnlineServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('k', 32)));
        $app['config']->set('database.default', env('DB_CONNECTION', 'testing'));
        $app['config']->set('cache.default', 'array');
        $app['config']->set('exact-online.client_id', 'client');
        $app['config']->set('exact-online.client_secret', 'secret');
        $app['config']->set('exact-online.redirect_uri', 'https://app.test/callback');
        $app['config']->set('exact-online.webhooks.enabled', true);
        $app['config']->set('exact-online.webhooks.secret', 'hook-secret');
        $app['config']->set('exact-online.oauth.enabled', true);
        $app['config']->set('exact-online.oauth.middleware', ['web']);
    }

    protected function connect(string $connection = 'default', int $expiresIn = 600, ?int $division = 100): Token
    {
        $token = new Token("access-{$connection}", "refresh-{$connection}", CarbonImmutable::now()->addSeconds($expiresIn), $division);
        $this->app->make(TokenStore::class)->save($connection, $token);

        return $token;
    }
}
