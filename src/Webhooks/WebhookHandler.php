<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Webhooks;

use Closure;
use Illuminate\Contracts\Bus\Dispatcher as Bus;
use Illuminate\Contracts\Cache\Factory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Pdik\ExactOnline\Contracts\CredentialsResolver;
use Pdik\ExactOnline\Contracts\ResolvesConnections;
use Pdik\ExactOnline\Events\WebhookReceived;
use Pdik\ExactOnline\Events\WebhookRejected;
use Pdik\ExactOnline\Exceptions\WebhookRejectedException;
use Pdik\ExactOnline\Jobs\ProcessWebhook;
use Pdik\ExactOnline\Support\EventDispatcher;
use Throwable;

/**
 * Receives webhooks: verify, drop repeats, queue, answer. Processing happens in ProcessWebhook.
 */
final class WebhookHandler
{
    /** Exact keeps retrying for 34 hours. */
    private const int REMEMBER_SECONDS = 172800;

    /** @var array<string, list<class-string|Closure(WebhookReceived): mixed>> */
    private array $listeners = [];

    public function __construct(private readonly EventDispatcher $events) {}

    /**
     * Register a handler for one topic, one topic and action ("Accounts.Delete") or everything ("*").
     *
     * A class name is fired as an event of its own; it receives the WebhookReceived event in its constructor.
     *
     * @param  class-string|Closure(WebhookReceived): mixed  $listener
     */
    public function on(Topic|string $topic, string|Closure $listener, ?Action $action = null): void
    {
        $this->listeners[Topic::name($topic).($action === null ? '' : ".{$action->value}")][] = $listener;
    }

    /**
     * Answer a webhook request. Call this from your own route if the built-in one does not fit.
     *
     * Leave the connection out to find it by the division in the notification.
     */
    public function handle(Request $request, ?string $connection = null): Response
    {
        $body = (string) $request->getContent();

        if (Signature::isValidationPing($body)) {
            return new Response('', 200);
        }

        try {
            $secrets = app()->make(CredentialsResolver::class)
                ->resolve($connection ?? (string) config('exact-online.default', 'default'))->webhookSecrets;
            $call = Signature::verify($body, $secrets);
        } catch (WebhookRejectedException $exception) {
            $this->events->dispatch(new WebhookRejected($connection ?? '', $exception->getMessage()));

            return new Response('', 401);
        }

        $connections = $connection !== null ? [$connection] : $this->connectionsFor($call);

        if ($connections === []) {
            // Answer 200 all the same: repeating it for 34 hours would not help.
            $this->events->dispatch(new WebhookRejected('', "No connection found for division {$call->division}."));
        }

        foreach ($connections as $name) {
            $this->queue($name, $call);
        }

        return new Response('', 200);
    }

    /**
     * Fire everything that listens to this webhook. Called from the queue.
     */
    public function process(string $connection, WebhookCall $call): void
    {
        $event = new WebhookReceived($connection, $call);
        $this->events->dispatch($event);
        event("exact-online.webhook.{$call->topic}.{$call->action->value}", [$event]);

        foreach (['*', $call->topic, "{$call->topic}.{$call->action->value}"] as $pattern) {
            $configured = (array) (config('exact-online.webhooks.events', [])[$pattern] ?? []);

            foreach ([...$configured, ...$this->listeners[$pattern] ?? []] as $listener) {
                if ($listener instanceof Closure) {
                    $listener($event);
                } else {
                    event(new $listener($event));
                }
            }
        }
    }

    private function queue(string $connection, WebhookCall $call): void
    {
        $cache = app()->make(Factory::class)->store(config('exact-online.cache_store'));
        $key = "exact-online:webhook:{$connection}:{$call->id}";

        if (! $cache->add($key, true, self::REMEMBER_SECONDS)) {
            return;
        }

        try {
            $job = new ProcessWebhook($connection, $call->raw);
            $job->onConnection(config('exact-online.webhooks.queue_connection'));
            $job->onQueue(config('exact-online.webhooks.queue'));

            app()->make(Bus::class)->dispatch($job);
        } catch (Throwable $exception) {
            // Let Exact's next attempt through.
            $cache->forget($key);

            throw $exception;
        }
    }

    /**
     * @return list<string>
     */
    private function connectionsFor(WebhookCall $call): array
    {
        return app()->make(ResolvesConnections::class)->connectionsForDivision($call->division);
    }
}
