<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Console;

use Illuminate\Console\Command;
use Pdik\ExactOnline\Entities\System\Division;
use Pdik\ExactOnline\ExactOnline;

final class DivisionsCommand extends Command
{
    protected $signature = 'exact-online:divisions {connection? : Name of the connection} {--use= : Make this division the default}';

    protected $description = 'List the divisions a connection can reach';

    public function handle(ExactOnline $exact): int
    {
        $connection = $this->argument('connection');
        $client = $exact->client($connection);

        if (is_string($this->option('use')) && $this->option('use') !== '') {
            $exact->useDivision((int) $this->option('use'), $connection);
        }

        $current = $client->division();

        $this->table(['', 'Code', 'Name', 'Country'], $client->system()->divisions()->select('Code', 'Description', 'Country')->lazy()
            ->map(fn (Division $division): array => [$division->Code === $current ? '*' : '', $division->Code, $division->Description, $division->Country])
            ->all());

        return self::SUCCESS;
    }
}
