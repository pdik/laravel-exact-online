<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Webhooks;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;
use Pdik\ExactOnline\Entities\Webhooks\WebhookSubscription;
use Pdik\ExactOnline\Exceptions\ConfigurationException;
use Pdik\ExactOnline\Exceptions\RequestRejectedException;
use Pdik\ExactOnline\Http\ExactClient;

/**
 * Manages the webhook subscriptions of one division. Exact allows one per topic for each app and division.
 */
final readonly class SubscriptionManager
{
    public function __construct(
        private ExactClient $client,
        private Repository $config,
    ) {}

    /**
     * Subscriptions made with the current authorisation. Those made by another user stay invisible.
     *
     * @return Collection<int, WebhookSubscription>
     */
    public function all(): Collection
    {
        return $this->client->query(WebhookSubscription::class)->get();
    }

    /**
     * Exact calls the URL at once with an empty POST, so it has to be live, public and on the domain of the redirect URI.
     *
     * @param  bool  $instant  Faster delivery, which Exact only offers for GoodsDeliveries.
     * @return WebhookSubscription|null Null when somebody else already subscribed this app to the topic.
     */
    public function subscribe(Topic|string $topic, ?string $callbackUrl = null, bool $instant = false): ?WebhookSubscription
    {
        try {
            return $this->client->query(WebhookSubscription::class)->create(array_filter([
                'Topic' => Topic::name($topic),
                'CallbackURL' => $this->callbackUrl($callbackUrl),
                'IsInstant' => $instant ?: null,
            ], fn (mixed $value): bool => $value !== null));
        } catch (RequestRejectedException $exception) {
            if (preg_match('/already exists|bestaat reeds|existiert bereits|existe déjà|ya existe/iu', $exception->reason) === 1) {
                return null;
            }

            throw $exception;
        }
    }

    /**
     * Make sure these topics arrive at the callback URL. Safe to run on every deploy.
     *
     * @param  iterable<Topic|string>  $topics
     * @param  bool  $prune  Also remove subscriptions to other topics.
     * @return array{created: list<string>, updated: list<string>, kept: list<string>, blocked: list<string>, removed: list<string>} Blocked topics were subscribed by another Exact user; Exact does not tell to which URL.
     */
    public function ensure(iterable $topics, ?string $callbackUrl = null, bool $prune = false): array
    {
        $callbackUrl = $this->callbackUrl($callbackUrl);
        $existing = $this->all()->keyBy('Topic');
        $result = ['created' => [], 'updated' => [], 'kept' => [], 'blocked' => [], 'removed' => []];
        $wanted = [];

        foreach ((new Collection($topics))->map(Topic::name(...))->unique() as $name) {
            $wanted[] = $name;
            $current = $existing->get($name);

            if ($current !== null && $current->CallbackURL === $callbackUrl) {
                $result['kept'][] = $name;

                continue;
            }

            if ($current !== null) {
                // Not delete and create: if Exact refuses the new URL, the old subscription has to survive.
                $this->client->query(WebhookSubscription::class)->update((string) $current->ID, ['CallbackURL' => $callbackUrl]);
                $result['updated'][] = $name;

                continue;
            }

            $result[$this->subscribe($name, $callbackUrl) === null ? 'blocked' : 'created'][] = $name;
        }

        foreach ($prune ? $existing->except($wanted) : [] as $subscription) {
            $this->unsubscribe($subscription);
            $result['removed'][] = (string) $subscription->Topic;
        }

        return $result;
    }

    public function unsubscribe(WebhookSubscription|string $subscription): void
    {
        $this->client->query(WebhookSubscription::class)->delete(is_string($subscription) ? $subscription : (string) $subscription->ID);
    }

    /**
     * Do this before disconnecting: without a token, subscriptions can no longer be removed.
     */
    public function unsubscribeAll(): int
    {
        return $this->all()->each(fn (WebhookSubscription $subscription) => $this->unsubscribe($subscription))->count();
    }

    private function callbackUrl(?string $url): string
    {
        $url ??= $this->config->get('exact-online.webhooks.callback_url');
        $url ??= Route::has('exact-online.webhook')
            ? route('exact-online.webhook', ['connection' => $this->client->connection])
            : throw new ConfigurationException('Enable the webhook route or pass a callback URL.');

        return str_starts_with($url, 'https://') ? $url : throw new ConfigurationException("Exact Online only calls https URLs, not [{$url}].");
    }
}
