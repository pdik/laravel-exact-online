<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Http;

use Illuminate\Contracts\Cache\Factory;
use Illuminate\Contracts\Cache\LockProvider;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Http\Client\Response;
use Pdik\ExactOnline\Exceptions\ConnectionFailedException;
use Pdik\ExactOnline\Exceptions\RateLimitedException;

/**
 * Keeps an app within Exact's fair-use rules, shared between all workers through the cache:
 *
 * - a budget per minute and per day for each app and division (read from the response headers);
 * - at most 10 errors per endpoint per hour, after which Exact blocks the API key;
 * - no parallel calls.
 */
final readonly class CallGuard
{
    public function __construct(
        private Factory $caches,
        private Repository $config,
    ) {}

    /**
     * @throws RateLimitedException when a budget is known to be used up
     */
    public function check(string $budget, string $path): void
    {
        foreach (['daily', 'minutely'] as $window) {
            $until = (int) $this->cache()->get($this->key($budget, $window));

            if ($until > now()->getTimestamp()) {
                throw new RateLimitedException("The {$window} Exact Online call budget is used up.", $until - now()->getTimestamp(), $window === 'daily');
            }
        }

        $limit = (int) $this->config->get('exact-online.limits.errors_per_hour', 8);
        $errors = (array) $this->cache()->get($this->key($budget, "errors:{$path}"), []);

        if ($limit > 0 && ($errors['count'] ?? 0) >= $limit && $errors['until'] > now()->getTimestamp()) {
            throw new RateLimitedException(
                "Calls to {$path} are paused: {$errors['count']} errors in an hour, and Exact Online blocks the app at 10.",
                $errors['until'] - now()->getTimestamp(),
            );
        }
    }

    public function record(string $budget, string $path, Response $response): void
    {
        foreach (['daily' => 'X-RateLimit-', 'minutely' => 'X-RateLimit-Minutely-'] as $window => $prefix) {
            $remaining = $this->header($response, $prefix.'Remaining');

            if ($remaining !== null && $remaining <= 0) {
                $this->exhaust($budget, $window, $this->secondsUntil($this->header($response, $prefix.'Reset'), $window));
            }
        }

        if (in_array($response->status(), [400, 401, 403, 404], true)) {
            $key = $this->key($budget, "errors:{$path}");
            $errors = (array) $this->cache()->get($key, []);
            $errors = ($errors['until'] ?? 0) > now()->getTimestamp() ? $errors : ['count' => 0, 'until' => now()->getTimestamp() + 3600];
            $errors['count']++;
            $this->cache()->put($key, $errors, 3600);
        }
    }

    /**
     * Turn a 429 into an exception that says how long to wait, and stop other workers meanwhile.
     */
    public function refused(string $budget, Response $response): RateLimitedException
    {
        $daily = $this->header($response, 'X-RateLimit-Remaining') === 0;
        $window = $daily ? 'daily' : 'minutely';
        $seconds = $this->header($response, 'Retry-After')
            ?? $this->secondsUntil($this->header($response, $daily ? 'X-RateLimit-Reset' : 'X-RateLimit-Minutely-Reset'), $window);
        $seconds = max(1, $seconds);

        $this->exhaust($budget, $window, $seconds);

        return new RateLimitedException("Exact Online refused the call: the {$window} budget is used up.", $seconds, $daily);
    }

    /**
     * Exact does not allow parallel calls, so run them one at a time per app and division.
     *
     * @template T
     *
     * @param  callable(): T  $call
     * @return T
     */
    public function sequentially(string $budget, callable $call): mixed
    {
        $store = $this->cache()->getStore();

        if (! $this->config->get('exact-online.limits.sequential', true) || ! $store instanceof LockProvider) {
            return $call();
        }

        $seconds = (int) $this->config->get('exact-online.http.timeout', 30) + (int) $this->config->get('exact-online.http.connect_timeout', 5) + 5;
        $lock = $store->lock("exact-online:call:{$budget}", $seconds);

        try {
            $lock->block((int) $this->config->get('exact-online.limits.sequential_wait', 60));
        } catch (LockTimeoutException $exception) {
            throw new ConnectionFailedException('Timed out waiting for other Exact Online calls to finish.', previous: $exception);
        }

        try {
            return $call();
        } finally {
            $lock->release();
        }
    }

    private function exhaust(string $budget, string $window, int $seconds): void
    {
        if ($seconds > 0) {
            $this->cache()->put($this->key($budget, $window), now()->getTimestamp() + $seconds, $seconds);
        }
    }

    /**
     * Exact documents the reset both as epoch milliseconds and as time left; tell them apart by size.
     */
    private function secondsUntil(?int $reset, string $window): int
    {
        $longest = $window === 'daily' ? 86400 : 60;

        $seconds = match (true) {
            // Without a header, look again after a minute, or after an hour for the daily budget.
            $reset === null => $window === 'daily' ? 3600 : 60,
            $reset > 100_000_000_000 => (int) ceil(($reset - now()->getTimestampMs()) / 1000),
            $reset > 1_000_000_000 => $reset - now()->getTimestamp(),
            default => $reset,
        };

        return max(0, min($seconds, $longest));
    }

    /**
     * A missing header says nothing, which is not the same as zero.
     */
    private function header(Response $response, string $name): ?int
    {
        $value = $response->header($name);

        return is_numeric($value) ? (int) $value : null;
    }

    private function key(string $budget, string $suffix): string
    {
        return "exact-online:budget:{$budget}:{$suffix}";
    }

    private function cache(): Cache
    {
        return $this->caches->store($this->config->get('exact-online.cache_store'));
    }
}
