<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Console;

use Illuminate\Console\Command;
use Illuminate\Contracts\Console\Isolatable;
use Pdik\ExactOnline\ExactOnline;

final class SyncCommand extends Command implements Isolatable
{
    protected $signature = 'exact-online:sync {connection? : Name of the connection} {--division= : Another division than the default} {--full : Start over}';

    protected $description = 'Read changes since the last run and fire them as RecordsChanged and RecordsDeleted';

    public function handle(ExactOnline $exact): int
    {
        $entities = (array) config('exact-online.sync', []);

        if ($entities === []) {
            $this->components->error('List what to read under exact-online.sync.');

            return self::FAILURE;
        }

        $client = $exact->client($this->argument('connection'));
        $client = $this->option('division') ? $client->forDivision((int) $this->option('division')) : $client;

        if ($this->option('full')) {
            $client->synchronizer()->reset();
        }

        foreach ($client->synchronizer()->run($entities) as $result) {
            $this->components->twoColumnDetail(class_basename($result->entity), $result->count.($result->full ? ' (full)' : ''));
        }

        return self::SUCCESS;
    }

    public function isolatableId(): string
    {
        return $this->argument('connection').'-'.$this->option('division');
    }
}
