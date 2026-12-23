<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Events;

use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\ExactOnline;
use Pdik\ExactOnline\Http\ExactClient;
use Pdik\ExactOnline\Webhooks\Action;
use Pdik\ExactOnline\Webhooks\WebhookCall;

/**
 * A verified webhook came in. Safe to queue: it holds no tokens and no client.
 */
class WebhookReceived extends ExactEvent
{
    public function __construct(
        string $connection,
        public readonly WebhookCall $call,
    ) {
        parent::__construct($connection);
    }

    /**
     * A client for the division the notification is about.
     */
    public function client(): ExactClient
    {
        return app(ExactOnline::class)->client($this->connection)->forDivision($this->call->division);
    }

    /**
     * Fetch the record as it is now. Null when it was deleted, or when the topic has no record to look up.
     */
    public function entity(string ...$select): ?Entity
    {
        $class = $this->call->knownTopic()?->entity();

        if ($class === null || $this->call->action === Action::Delete) {
            return null;
        }

        return $this->client()->query($class)->select(array_values($select))->find($this->call->key);
    }
}
