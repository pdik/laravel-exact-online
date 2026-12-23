<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Support;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Database\DatabaseManager;
use PDO;

/**
 * Runs queries apart from any transaction of the caller, by opening a second connection while there is one.
 *
 * Use it in a token store of your own: a rollback must not bring back a refresh token that Exact has already revoked.
 */
final readonly class OutsideTransaction
{
    private const string SEPARATE = 'exact-online-tokens';

    public function __construct(private DatabaseManager $database, private Application $app) {}

    /**
     * @template T
     *
     * @param  callable(string|null): T  $callback  Receives the name of the connection to use.
     * @return T
     */
    public function run(?string $connection, callable $callback): mixed
    {
        $current = $this->database->connection($connection);

        // SQLite allows one writer, so a second connection would wait for the transaction it is called from. Tests
        // usually run inside a transaction that has to see and roll back everything.
        if ($current->transactionLevel() === 0 || $current->getDriverName() === 'sqlite' || $this->app->runningUnitTests()) {
            return $callback($connection);
        }

        $config = $current->getConfig();
        // Eloquent saves a model through the connection its row says it came from.
        $config['name'] = self::SEPARATE;
        // A persistent connection would be the very session that holds the transaction.
        $config['options'] = [PDO::ATTR_PERSISTENT => false] + ($config['options'] ?? []);
        $this->database->connectUsing(self::SEPARATE, $config, force: true);

        try {
            return $callback(self::SEPARATE);
        } finally {
            $this->database->purge(self::SEPARATE);
        }
    }
}
