<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Pdik\ExactOnline\Exceptions\ExactOnlineException;
use Pdik\ExactOnline\Exceptions\RateLimitedException;
use Pdik\ExactOnline\Jobs\Middleware\ReleaseWhenThrottled;
use Pdik\ExactOnline\Webhooks\WebhookCall;
use Pdik\ExactOnline\Webhooks\WebhookHandler;

final class ProcessWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    /** Below the default retry_after of 90, so that no second worker starts on the same job. */
    public int $timeout = 80;

    /** For lasting problems. Temporary ones are retried for a day. */
    public int $maxExceptions = 3;

    public function __construct(
        public readonly string $exactConnection,
        public readonly string $content,
    ) {}

    /**
     * @return list<object>
     */
    public function middleware(): array
    {
        return [new ReleaseWhenThrottled];
    }

    /**
     * @return list<int>
     */
    public function backoff(): array
    {
        return [30, 120, 600];
    }

    public function retryUntil(): \DateTimeInterface
    {
        return now()->addDay();
    }

    public function handle(WebhookHandler $webhooks): void
    {
        // The queue does the retrying, which keeps the job within its timeout.
        $http = config('exact-online.http');
        config(['exact-online.http' => ['retries' => 0] + (array) $http]);

        try {
            $webhooks->process($this->exactConnection, WebhookCall::fromContent($this->content));
        } catch (RateLimitedException $exception) {
            throw $exception;
        } catch (ExactOnlineException $exception) {
            if (! $exception->isTransient() || ! ReleaseWhenThrottled::canRelease($this)) {
                throw $exception;
            }

            if ($this->attempts() === 1) {
                report($exception);
            }

            $this->release([30, 120, 600][$this->attempts() - 1] ?? 3600);
        } finally {
            config(['exact-online.http' => $http]);
        }
    }

    /**
     * @return list<string>
     */
    public function tags(): array
    {
        return ['exact-online', "exact-online:{$this->exactConnection}"];
    }
}
