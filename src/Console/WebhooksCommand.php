<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Console;

use Illuminate\Console\Command;
use Pdik\ExactOnline\Entities\Webhooks\WebhookSubscription;
use Pdik\ExactOnline\ExactOnline;

final class WebhooksCommand extends Command
{
    protected $signature = 'exact-online:webhooks
        {action=list : list, sync (subscribe to exact-online.webhooks.topics) or clear}
        {connection? : Name of the connection}
        {--url= : Callback URL, when it is not the built-in route}
        {--prune : With sync, also remove subscriptions to other topics}';

    protected $description = 'Manage webhook subscriptions';

    public function handle(ExactOnline $exact): int
    {
        $subscriptions = $exact->client($this->argument('connection'))->webhookSubscriptions();

        switch ($this->argument('action')) {
            case 'list':
                $this->table(['Topic', 'Callback URL', 'ID'], $subscriptions->all()
                    ->map(fn (WebhookSubscription $subscription): array => [$subscription->Topic, $subscription->CallbackURL, $subscription->ID])
                    ->all());

                return self::SUCCESS;

            case 'sync':
                $result = $subscriptions->ensure((array) config('exact-online.webhooks.topics', []), $this->option('url') ?: null, (bool) $this->option('prune'));

                foreach ($result as $outcome => $topics) {
                    $this->components->twoColumnDetail(ucfirst($outcome), implode(', ', $topics) ?: '-');
                }

                if ($result['blocked'] !== []) {
                    $this->components->warn('Another Exact user of this app already subscribed to the blocked topics. Check that those arrive, or have that user remove them.');
                }

                return self::SUCCESS;

            case 'clear':
                $this->components->info($subscriptions->unsubscribeAll().' subscriptions removed.');

                return self::SUCCESS;
        }

        $this->components->error('Unknown action. Use list, sync or clear.');

        return self::INVALID;
    }
}
