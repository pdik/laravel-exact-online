<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Support;

use Pdik\ExactOnline\Events\ExactEvent;
use Pdik\ExactOnline\Exceptions\ConfigurationException;

/**
 * Sends package events, honouring the `exact-online.events` map: replace an event with your own class
 * (it receives the original in its constructor) or set it to false to silence it.
 *
 * A singleton that holds customisations only: config and dispatcher are looked up on use, so that Octane requests and
 * Event::fake() get their own.
 */
final class EventDispatcher
{
    /** @var array<class-string<ExactEvent>, class-string|callable(ExactEvent): ?object|false> */
    private array $overrides = [];

    /**
     * @param  class-string<ExactEvent>  $event
     * @param  class-string|callable(ExactEvent): ?object|false  $replacement
     */
    public function replace(string $event, string|callable|false $replacement): void
    {
        $this->overrides[$event] = $replacement;
    }

    public function dispatch(ExactEvent $event): void
    {
        $replacement = $this->overrides[$event::class] ?? config('exact-online.events', [])[$event::class] ?? null;

        $custom = match (true) {
            $replacement === null, $replacement === true => $event,
            $replacement === false => null,
            is_string($replacement) && class_exists($replacement) => new $replacement($event),
            is_callable($replacement) => $replacement($event),
            default => throw new ConfigurationException('Invalid replacement configured for event ['.$event::class.'].'),
        };

        if ($custom !== null) {
            event($custom);
        }
    }
}
