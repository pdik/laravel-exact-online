<?php

declare(strict_types=1);

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use Pdik\ExactOnline\Auth\Token;
use Pdik\ExactOnline\Auth\TokenManager;
use Pdik\ExactOnline\Contracts\TokenStore;
use Pdik\ExactOnline\Events\AuthorizationLost;
use Pdik\ExactOnline\Events\ConnectionAuthorized;
use Pdik\ExactOnline\Events\TokenRefreshed;
use Pdik\ExactOnline\Exceptions\AuthorizationLostException;
use Pdik\ExactOnline\Exceptions\ConfigurationException;
use Pdik\ExactOnline\Exceptions\ForbiddenException;
use Pdik\ExactOnline\Exceptions\NotConnectedException;
use Pdik\ExactOnline\Exceptions\TokenRequestException;
use Pdik\ExactOnline\Exceptions\UnauthorizedException;
use Pdik\ExactOnline\Facades\ExactOnline;

function tokenResponse(string $suffix = 'new'): array
{
    // Exact sends expires_in as a string.
    return ['access_token' => "access-{$suffix}", 'refresh_token' => "refresh-{$suffix}", 'token_type' => 'bearer', 'expires_in' => '600'];
}

it('builds the authorisation url for the configured country', function () {
    config(['exact-online.region' => 'uk']);

    expect(ExactOnline::authorizationUrl('abc'))
        ->toStartWith('https://start.exactonline.co.uk/api/oauth2/auth?')
        ->toContain('client_id=client', 'state=abc', 'response_type=code', 'redirect_uri=https%3A%2F%2Fapp.test%2Fcallback');
});

it('authorises, stores encrypted tokens and picks the current division', function () {
    Event::fake([ConnectionAuthorized::class]);
    Http::fake([
        '*/api/oauth2/token' => Http::response(tokenResponse()),
        '*/api/v1/current/Me*' => Http::response(rows([['CurrentDivision' => 4711]])),
    ]);

    $token = ExactOnline::authorize('code', 'tenant-1');

    expect($token->division)->toBe(4711)
        ->and($token->accessToken)->toBe('access-new')
        ->and(DB::table('exact_online_connections')->value('access_token'))->not->toContain('access-new');
    Event::assertDispatched(ConnectionAuthorized::class, fn ($event) => $event->connection === 'tenant-1' && $event->division === 4711);
});

it('keeps the tokens when looking up the division fails', function () {
    Http::fake([
        '*/api/oauth2/token' => Http::response(tokenResponse()),
        '*/api/v1/current/Me*' => Http::response(exactError('No'), 403),
    ]);

    expect(fn () => ExactOnline::authorize('code'))->toThrow(ForbiddenException::class)
        ->and(ExactOnline::isConnected())->toBeTrue();
});

it('does not refresh a token that is still usable', function () {
    $this->connect(expiresIn: 16);

    expect(ExactOnline::keepAlive()->accessToken)->toBe('access-default');
    Http::assertNothingSent();
});

it('rotates and stores an expiring token', function () {
    Event::fake([TokenRefreshed::class]);
    $this->connect(expiresIn: 14);
    Http::fake(['*/api/oauth2/token' => Http::response(tokenResponse())]);

    ExactOnline::keepAlive();

    $stored = app(TokenStore::class)->find('default');
    expect($stored->refreshToken)->toBe('refresh-new')->and($stored->division)->toBe(100);
    Http::assertSent(fn (Request $request) => $request['refresh_token'] === 'refresh-default' && $request['grant_type'] === 'refresh_token');
    Event::assertDispatchedTimes(TokenRefreshed::class, 1);
});

it('reuses the result when another process refreshed while waiting', function () {
    $stale = $this->connect(expiresIn: -5);
    app(TokenStore::class)->save('default', new Token('access-other', 'refresh-other', now()->toImmutable()->addMinutes(10), 100));

    expect(app(TokenManager::class)->refresh('default', $stale)->accessToken)->toBe('access-other');
    Http::assertNothingSent();
});

it('holds a lock during the refresh and frees it afterwards, also on failure', function () {
    $this->connect(expiresIn: -5);
    $free = null;
    Http::fake(['*/api/oauth2/token' => function () use (&$free) {
        $free = Cache::lock('exact-online:refresh:default', 5)->get();

        return Http::response(['error' => 'server_error'], 500);
    }]);

    expect(fn () => ExactOnline::keepAlive())->toThrow(TokenRequestException::class)
        ->and($free)->toBeFalse()
        ->and(Cache::lock('exact-online:refresh:default', 5)->get())->toBeTrue();
    Http::assertSentCount(1);
});

it('reports a lost authorisation', function (array $body, int $status) {
    Event::fake([AuthorizationLost::class]);
    $this->connect(expiresIn: -5);
    Http::fake(['*/api/oauth2/token' => Http::response($body, $status)]);

    expect(fn () => ExactOnline::keepAlive())->toThrow(AuthorizationLostException::class);
    Event::assertDispatched(AuthorizationLost::class);
})->with([
    'invalid grant' => [['error' => 'invalid_grant'], 400],
    'reused refresh token' => [['error' => 'unauthorized', 'error_description' => 'Old refresh token used.'], 401],
    'garbled refresh token' => [['error' => 'invalid_request', 'error_description' => 'Handle could not be extracted'], 400],
]);

it('does not mistake a refresh that came too early for a lost authorisation', function (int $status) {
    Event::fake([AuthorizationLost::class]);
    $this->connect(expiresIn: 10);
    Http::fake(['*/api/oauth2/token' => Http::response(['error' => 'access_denied', 'error_description' => 'Rate limit exceeded: access_token not expired'], $status)]);

    expect(ExactOnline::keepAlive()->accessToken)->toBe('access-default');
    Event::assertNotDispatched(AuthorizationLost::class);
})->with([400, 401]);

it('refreshes once after a 401 and repeats the call', function () {
    $this->connect();
    Http::fake([
        '*/api/oauth2/token' => Http::response(tokenResponse()),
        '*/crm/Accounts*' => fn (Request $request) => $request->hasHeader('Authorization', 'Bearer access-new')
            ? Http::response(rows([['ID' => GUID]]))
            : Http::response('', 401),
    ]);

    expect(ExactOnline::crm()->accounts()->get())->toHaveCount(1);
    Http::assertSentCount(3);
});

it('gives up when the new token is refused too', function () {
    $this->connect();
    Http::fake([
        '*/api/oauth2/token' => Http::response(tokenResponse()),
        '*/crm/Accounts*' => Http::response('', 401, ['Reason' => 'AuthenticationRequired']),
    ]);

    expect(fn () => ExactOnline::crm()->accounts()->get())->toThrow(UnauthorizedException::class, 'AuthenticationRequired');
    Http::assertSentCount(3);
});

it('keeps connections apart', function () {
    $this->connect('a', division: 1);
    $this->connect('b', division: 2);
    Http::fake(['*' => Http::response(rows([]))]);

    ExactOnline::client('a')->crm()->accounts()->get();
    ExactOnline::client('b')->crm()->accounts()->get();

    Http::assertSentInOrder([
        fn (Request $request) => str_contains($request->url(), '/v1/1/crm') && $request->hasHeader('Authorization', 'Bearer access-a'),
        fn (Request $request) => str_contains($request->url(), '/v1/2/crm') && $request->hasHeader('Authorization', 'Bearer access-b'),
    ]);
});

it('disconnects', function () {
    $this->connect();
    ExactOnline::disconnect();

    expect(ExactOnline::isConnected())->toBeFalse()
        ->and(fn () => ExactOnline::crm()->accounts()->get())->toThrow(NotConnectedException::class);
});

it('lets listeners of token events change the connection', function () {
    $this->connect(expiresIn: -5);
    Http::fake(['*/api/oauth2/token' => Http::response(['error' => 'invalid_grant'], 400)]);
    Event::listen(AuthorizationLost::class, fn ($event) => ExactOnline::disconnect($event->connection));

    expect(fn () => ExactOnline::keepAlive())->toThrow(AuthorizationLostException::class)
        ->and(ExactOnline::isConnected())->toBeFalse();
    Sleep::assertNeverSlept();
});

it('recovers from tokens encrypted with another key', function (Closure $recover, bool $connected) {
    $this->connect();
    DB::table('exact_online_connections')->update(['access_token' => 'garbage', 'refresh_token' => 'garbage']);
    Http::fake(['*/api/oauth2/token' => Http::response(tokenResponse())]);

    expect(ExactOnline::isConnected())->toBeFalse()
        ->and(fn () => ExactOnline::keepAlive())->toThrow(ConfigurationException::class, 'APP_KEY');
    $recover();
    expect(ExactOnline::isConnected())->toBe($connected);
})->with([
    'connect again' => [fn () => ExactOnline::authorize('code', division: 5), true],
    'disconnect' => [fn () => ExactOnline::disconnect(), false],
]);

it('keeps the chosen division when connecting again', function () {
    $this->connect(division: 123);
    Http::fake(['*/api/oauth2/token' => Http::response(tokenResponse())]);

    expect(ExactOnline::authorize('code')->division)->toBe(123)
        ->and(ExactOnline::authorize('code', division: 5)->division)->toBe(5);
});

it('hides secrets when dumped', function () {
    expect(print_r($this->connect(), true))->not->toContain('access-default', 'refresh-default');
});

it('protects the oauth callback with a state', function () {
    Http::fake([
        '*/api/oauth2/token' => Http::response(tokenResponse()),
        '*/current/Me*' => Http::response(rows([['CurrentDivision' => 9]])),
    ]);

    $this->get('/exact-online/callback?code=x&state=forged')->assertForbidden();
    parse_str((string) parse_url($this->get('/exact-online/connect')->assertRedirect()->headers->get('Location'), PHP_URL_QUERY), $query);
    $this->get('/exact-online/callback?code=x&state='.$query['state'])->assertRedirect('/');
    $this->get('/exact-online/callback?code=x&state='.$query['state'])->assertForbidden();

    expect(ExactOnline::isConnected())->toBeTrue();
});

it('asks a dead refresh token only once', function () {
    Event::fake([AuthorizationLost::class]);
    $this->connect(expiresIn: -5);
    Http::fake(['*/api/oauth2/token' => Http::response(['error' => 'invalid_grant'], 400)]);

    foreach (range(1, 5) as $ignored) {
        expect(fn () => ExactOnline::keepAlive())->toThrow(AuthorizationLostException::class);
    }

    Http::assertSentCount(1);
    Event::assertDispatchedTimes(AuthorizationLost::class, 1);

    app(TokenStore::class)->save('default', new Token('a', 'other', now()->toImmutable()->addMinutes(10), 1));
    expect(ExactOnline::keepAlive()->accessToken)->toBe('a');
});

it('does not hammer the token endpoint with wrong client credentials', function () {
    $this->connect(expiresIn: -5);
    Http::fake(['*/api/oauth2/token' => Http::response(['error' => 'invalid_client'], 401)]);

    foreach (range(1, 3) as $ignored) {
        expect(fn () => ExactOnline::keepAlive())->toThrow(TokenRequestException::class, 'invalid_client');
    }

    Http::assertSentCount(1);
    config(['exact-online.client_secret' => 'fixed']);
    expect(fn () => ExactOnline::keepAlive())->toThrow(TokenRequestException::class);
    Http::assertSentCount(2);
});

it('changes tokens only while no refresh is running', function (Closure $change) {
    $this->connect();
    Http::fake(['*/api/oauth2/token' => Http::response(tokenResponse())]);
    $locked = null;
    $inner = app(TokenStore::class);
    app()->instance(TokenStore::class, new class($inner, $locked) implements TokenStore
    {
        public function __construct(private TokenStore $inner, private mixed &$locked) {}

        public function find(string $connection): ?Token
        {
            return $this->inner->find($connection);
        }

        public function save(string $connection, Token $token): void
        {
            $this->locked = ! Cache::lock('exact-online:refresh:default', 5)->get();
            $this->inner->save($connection, $token);
        }

        public function forget(string $connection): void
        {
            $this->locked = ! Cache::lock('exact-online:refresh:default', 5)->get();
            $this->inner->forget($connection);
        }
    });

    $change();
    expect($locked)->toBeTrue();
})->with([
    'authorize' => [fn () => ExactOnline::authorize('code', division: 5)],
    'disconnect' => [fn () => ExactOnline::disconnect()],
]);

it('keeps new tokens even when the lock stays taken', function () {
    Http::fake(['*/api/oauth2/token' => Http::response(tokenResponse())]);
    Cache::lock('exact-online:refresh:default', 1000)->get();
    Sleep::fake(syncWithCarbon: true);

    expect(ExactOnline::authorize('code', division: 5)->accessToken)->toBe('access-new');
});
