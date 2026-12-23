<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Webhooks;

use Carbon\CarbonImmutable;
use JsonException;
use Pdik\ExactOnline\Exceptions\WebhookRejectedException;
use Pdik\ExactOnline\Support\Cast;

/**
 * A verified notification: something changed, go and look. It carries no data of the record itself.
 */
final readonly class WebhookCall
{
    /**
     * @param  array<string, mixed>  $content
     */
    private function __construct(
        /** Identical for repeated deliveries of the same notification. */
        public string $id,
        public string $topic,
        public Action $action,
        public string $key,
        public int $division,
        public ?string $endpoint,
        public ?CarbonImmutable $occurredAt,
        public array $content,
        /** The Content node exactly as Exact sent it. */
        public string $raw,
    ) {}

    /**
     * @param  string  $json  The raw Content node.
     */
    public static function fromContent(string $json): self
    {
        try {
            $content = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw new WebhookRejectedException('The webhook content is not valid JSON.');
        }

        if (! is_array($content) || ! is_string($content['Topic'] ?? null) || ! is_numeric($content['Division'] ?? null) || ! is_string($content['Key'] ?? null)) {
            throw new WebhookRejectedException('The webhook content has no topic, division or key.');
        }

        return new self(
            id: hash('sha256', $json),
            topic: $content['Topic'],
            action: strcasecmp((string) ($content['Action'] ?? ''), 'delete') === 0 ? Action::Delete : Action::Update,
            key: trim($content['Key'], '{}'),
            division: (int) $content['Division'],
            endpoint: is_string($content['ExactOnlineEndpoint'] ?? null) ? $content['ExactOnlineEndpoint'] : null,
            occurredAt: is_string($content['EventCreatedOn'] ?? null) ? Cast::fromApi('datetime', $content['EventCreatedOn']) : null,
            content: $content,
            raw: $json,
        );
    }

    /**
     * The topic as an enum, or null when this package does not know it.
     */
    public function knownTopic(): ?Topic
    {
        return Topic::tryFrom($this->topic);
    }

    public function is(Topic|string $topic, ?Action $action = null): bool
    {
        return $this->topic === Topic::name($topic) && ($action === null || $this->action === $action);
    }
}
