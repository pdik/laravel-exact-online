<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Jobs\Middleware;

use Closure;
use Illuminate\Queue\Jobs\SyncJob;
use Pdik\ExactOnline\Exceptions\RateLimitedException;

/**
 * Job middleware: when a call budget is used up, put the job back until it is refilled instead of failing it.
 *
 * Meanwhile calls do not sleep for the minute budget, since that would run into the timeout of the job.
 *
 * Releasing counts as an attempt, so give such jobs a retryUntil() and maxExceptions rather than a low $tries.
 */
final class ReleaseWhenThrottled
{
    private const int LONGEST_DELAY = 3 * 3600;

    /**
     * @param  Closure(object): mixed  $next
     */
    public function handle(object $job, Closure $next): mixed
    {
        $limits = config('exact-online.limits');

        if (self::canRelease($job)) {
            config(['exact-online.limits' => [
                'max_wait' => 0,
                'sequential_wait' => min(20, (int) ($limits['sequential_wait'] ?? 60)),
            ] + (array) $limits]);
        }

        try {
            return $next($job);
        } catch (RateLimitedException $exception) {
            if (! self::canRelease($job)) {
                throw $exception;
            }

            // A little spread keeps waiting jobs from all returning at once.
            // The cap is there because SQS refuses delays over 12 hours; an early return costs no call.
            $job->release(min($exception->retryAfter, self::LONGEST_DELAY) + random_int(1, 15));

            return null;
        } finally {
            config(['exact-online.limits' => $limits]);
        }
    }

    /**
     * Without a real queue behind it, releasing a job means losing it.
     */
    public static function canRelease(object $job): bool
    {
        return method_exists($job, 'release') && isset($job->job) && ! $job->job instanceof SyncJob;
    }
}
