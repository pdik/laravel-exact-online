<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Console;

use Illuminate\Console\Command;
use Pdik\ExactOnline\ExactOnline;
use Pdik\ExactOnline\Exceptions\ExactOnlineException;

final class KeepAliveCommand extends Command
{
    protected $signature = 'exact-online:keep-alive {connections?* : Names of the connections, the default one if left out}';

    protected $description = 'Refresh tokens so that quiet connections do not lapse after 30 days';

    public function handle(ExactOnline $exact): int
    {
        $failed = false;

        foreach ($this->argument('connections') ?: [null] as $connection) {
            try {
                $token = $exact->keepAlive($connection);
                $this->components->info(($connection ?? 'default').': valid until '.$token->expiresAt->toDateTimeString());
            } catch (ExactOnlineException $exception) {
                $failed = true;
                $this->components->error(($connection ?? 'default').': '.$exception->getMessage());
            }
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
