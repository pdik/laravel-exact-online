<?php

declare(strict_types=1);

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Queue\Jobs\SyncJob;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use Pdik\ExactOnline\Events\RateLimited;
use Pdik\ExactOnline\Events\ResponseReceived;
use Pdik\ExactOnline\Exceptions\ConnectionFailedException;
use Pdik\ExactOnline\Exceptions\NotFoundException;
use Pdik\ExactOnline\Exceptions\OutcomeUnknownException;
use Pdik\ExactOnline\Exceptions\RateLimitedException;
use Pdik\ExactOnline\Exceptions\RequestRejectedException;
use Pdik\ExactOnline\Exceptions\ServerException;
use Pdik\ExactOnline\Facades\ExactOnline;
use Pdik\ExactOnline\Jobs\Middleware\ReleaseWhenThrottled;

beforeEach(fn () => $this->connect());

it('waits out the minute budget and repeats the call, writes included', function () {
    Event::fake([RateLimited::class]);
    Http::fakeSequence()
        ->push('', 429, ['X-RateLimit-Remaining' => 4000, 'X-RateLimit-Minutely-Remaining' => 0, 'X-RateLimit-Minutely-Reset' => now()->addSeconds(20)->getTimestampMs()])
        ->push(['d' => ['ID' => GUID]], 201);
    Sleep::whenFakingSleep(fn ($duration) => $this->travel((int) $duration->totalSeconds)->seconds());

    expect(ExactOnline::crm()->accounts()->create(['Name' => 'x'])->ID)->toBe(GUID);
    Sleep::assertSlept(fn ($duration) => (int) $duration->totalSeconds === 20);
    Event::assertDispatched(RateLimited::class, fn ($event) => $event->retryAfter === 20 && ! $event->daily);
});

it('does not wait for the daily budget and stops other calls', function () {
    Http::fake(['*' => Http::response('', 429, ['X-RateLimit-Remaining' => 0, 'X-RateLimit-Reset' => now()->addHours(3)->getTimestampMs()])]);

    foreach (range(1, 3) as $ignored) {
        try {
            ExactOnline::crm()->accounts()->get();
            $this->fail();
        } catch (RateLimitedException $exception) {
            expect($exception->daily)->toBeTrue()->and($exception->retryAfter)->toBe(10800);
        }
    }

    Http::assertSentCount(1);
    Sleep::assertNeverSlept();
});

it('holds back once a response says the budget is empty', function () {
    config(['exact-online.limits.max_wait' => 0]);
    Http::fake(['*' => Http::response(rows([]), 200, ['X-RateLimit-Minutely-Remaining' => 0])]);

    ExactOnline::crm()->accounts()->get();
    expect(fn () => ExactOnline::crm()->contacts()->get())->toThrow(RateLimitedException::class);
    ExactOnline::forDivision(200)->crm()->accounts()->get();

    Http::assertSentCount(2);
});

it('does not read a missing header as an empty budget', function () {
    Http::fake(['*' => Http::response(rows([]))]);

    ExactOnline::crm()->accounts()->get();
    ExactOnline::crm()->accounts()->get();

    Http::assertSentCount(2);
});

it('pauses an endpoint before Exact blocks the app', function () {
    Http::fake(['*crm*' => Http::response(exactError('Nope'), 404), '*' => Http::response(rows([]))]);

    foreach (range(1, 8) as $ignored) {
        expect(fn () => ExactOnline::client()->get('crm/Accounts'))->toThrow(NotFoundException::class);
    }

    expect(fn () => ExactOnline::client()->get('crm/Accounts'))->toThrow(RateLimitedException::class, 'paused');
    Http::assertSentCount(8);

    ExactOnline::logistics()->items()->get();
    $this->travel(61)->minutes();
    $this->connect();
    expect(fn () => ExactOnline::client()->get('crm/Accounts'))->toThrow(NotFoundException::class);
});

it('retries reads when Exact is unavailable', function () {
    Http::fakeSequence()->push('', 503)->push('', 502)->push(rows([['ID' => GUID]]));

    expect(ExactOnline::crm()->accounts()->get())->toHaveCount(1);
});

it('gives up on reads after the configured retries', function () {
    Http::fake(['*' => Http::response('', 503)]);

    expect(fn () => ExactOnline::crm()->accounts()->get())->toThrow(ServerException::class);
    Http::assertSentCount(3);
});

it('never repeats a create with an unknown outcome', function (Closure $answer) {
    $calls = 0;
    Http::fake(['*' => function () use ($answer, &$calls) {
        $calls++;

        return $answer();
    }]);

    expect(fn () => ExactOnline::crm()->accounts()->create(['Name' => 'x']))->toThrow(OutcomeUnknownException::class)
        ->and($calls)->toBe(1);
})->with([
    'gateway timeout' => [fn () => Http::response('', 504)],
    'timeout' => [fn () => throw new ConnectionException('cURL error 28: Operation timed out')],
]);

it('knows a create never arrived when no connection was made', function () {
    $previous = new ConnectException('refused', new Request('POST', '/'), null, ['errno' => 7]);
    Http::fake(['*' => fn () => throw new ConnectionException('refused', 0, $previous)]);

    expect(fn () => ExactOnline::crm()->accounts()->create(['Name' => 'x']))->toThrow(ConnectionFailedException::class);
});

it('tells a refused connection from one that breaks off after sending', function (bool $listening, string $expected) {
    $server = stream_socket_server('tcp://127.0.0.1:0');
    $address = stream_socket_get_name($server, false);
    $listening ?: fclose($server);
    // Accepted by the system, but nobody answers.
    config(['exact-online.base_url' => "http://{$address}", 'exact-online.http.timeout' => 1]);
    Http::allowStrayRequests();

    expect(fn () => ExactOnline::crm()->accounts()->create(['Name' => 'x']))->toThrow($expected);
})->with([
    'refused' => [false, ConnectionFailedException::class],
    'no answer' => [true, OutcomeUnknownException::class],
]);

it('treats a 500 with an explanation as a rejection', function () {
    Http::fake(['*' => Http::response(exactError('Ongeldig: Dagboek'), 500, ['X-Exact-Correlation-Id' => 'abc'])]);

    try {
        ExactOnline::crm()->accounts()->create(['Name' => 'x']);
        $this->fail();
    } catch (RequestRejectedException $exception) {
        expect($exception->reason)->toBe('Ongeldig: Dagboek')
            ->and($exception->correlationId)->toBe('abc')
            ->and($exception->isTransient())->toBeFalse();
    }
});

it('runs calls one at a time per division and frees the lock', function () {
    $free = [];
    $key = 'exact-online:call:'.hash('xxh128', 'client').':100';
    Http::fake(['*' => function () use (&$free, $key) {
        $free[] = Cache::lock($key, 5)->get();

        return Http::response('', 400);
    }]);

    expect(fn () => ExactOnline::crm()->accounts()->get())->toThrow(RequestRejectedException::class)
        ->and($free)->toBe([false])
        ->and(Cache::lock($key, 5)->get())->toBeTrue();
});

it('reports calls without business data', function () {
    Event::fake([ResponseReceived::class]);
    Http::fake(['*' => Http::response(rows([]), 200, ['X-RateLimit-Remaining' => 4999])]);

    ExactOnline::crm()->accounts()->where('Name', 'Secret BV')->get();

    Event::assertDispatched(ResponseReceived::class, fn ($event) => $event->path === 'crm/Accounts' && $event->division === 100
        && $event->dailyRemaining === 4999 && $event->minutelyRemaining === null && ! str_contains(serialize($event), 'Secret'));
});

function throttledJob(mixed $queueJob, int $retryAfter): ?int
{
    $job = new class($queueJob)
    {
        public ?int $delay = null;

        public function __construct(public mixed $job) {}

        public function release(int $delay): void
        {
            $this->delay = $delay;
        }
    };

    (new ReleaseWhenThrottled)->handle($job, fn () => throw new RateLimitedException('x', $retryAfter, true));

    return $job->delay;
}

it('releases throttled jobs until the budget is back', function () {
    expect(throttledJob(new stdClass, 300))->toBeBetween(301, 315)
        ->and(throttledJob(new stdClass, 60000))->toBeLessThan(43200);
});

it('does not sleep in a job that can be released, and restores the settings', function () {
    config(['exact-online.limits' => ['sequential' => true]]);
    $seen = null;
    $job = new class
    {
        public ?object $job;

        public function __construct()
        {
            $this->job = new stdClass;
        }

        public function release(int $delay): void {}
    };
    (new ReleaseWhenThrottled)->handle($job, function () use (&$seen) {
        $seen = config('exact-online.limits');
    });

    expect($seen)->toEqual(['sequential' => true, 'max_wait' => 0, 'sequential_wait' => 20])
        ->and(config('exact-online.limits'))->toBe(['sequential' => true]);
});

it('does not release a job that no queue would bring back', function () {
    expect(fn () => throttledJob(null, 300))->toThrow(RateLimitedException::class)
        ->and(fn () => throttledJob(new SyncJob(app(), '{}', 'sync', 'sync'), 300))->toThrow(RateLimitedException::class);
});
