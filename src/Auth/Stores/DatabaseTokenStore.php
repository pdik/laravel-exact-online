<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Auth\Stores;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Database\DatabaseManager;
use Illuminate\Database\Eloquent\Builder;
use Pdik\ExactOnline\Auth\Token;
use Pdik\ExactOnline\Contracts\ResolvesConnections;
use Pdik\ExactOnline\Contracts\TokenStore;
use Pdik\ExactOnline\Exceptions\ConfigurationException;
use Pdik\ExactOnline\Models\ExactConnection;
use PDO;

/**
 * Default store: one row per connection with encrypted tokens.
 *
 * Inside a transaction of your app it switches to a database connection of its own. Otherwise a rollback would bring
 * back a refresh token that Exact has already revoked, and other workers would keep reading it until the commit.
 */
final class DatabaseTokenStore implements ResolvesConnections, TokenStore
{
    private const string SEPARATE = 'exact-online-tokens';

    public function __construct(
        private readonly DatabaseManager $database,
        private readonly Repository $config,
        private readonly Application $app,
    ) {}

    public function find(string $connection): ?Token
    {
        // Built inside the callback: casting the row's date needs its database connection.
        return $this->using(function (Builder $query) use ($connection): ?Token {
            $row = $query->where('name', $connection)->first();

            try {
                return $row === null ? null : new Token($row->access_token, $row->refresh_token, $row->expires_at, $row->division);
            } catch (DecryptException $exception) {
                throw new ConfigurationException("The tokens of connection [{$connection}] cannot be decrypted. Restore the APP_KEY they were saved with, or connect again.", previous: $exception);
            }
        });
    }

    public function save(string $connection, Token $token): void
    {
        // An upsert does not look at the old values, which may be undecryptable or come from a lagging replica.
        $this->using(fn (Builder $query): int => $query->upsert([$query->newModelInstance([
            'name' => $connection,
            'access_token' => $token->accessToken,
            'refresh_token' => $token->refreshToken,
            'expires_at' => $token->expiresAt,
            'division' => $token->division,
        ])->getAttributes()], ['name'], ['access_token', 'refresh_token', 'expires_at', 'division']));
    }

    public function forget(string $connection): void
    {
        $this->using(fn (Builder $query): mixed => $query->where('name', $connection)->delete());
    }

    public function connectionsForDivision(int $division): array
    {
        return array_values($this->using(fn (Builder $query): array => $query->where('division', $division)->orderBy('id')->pluck('name')->map(strval(...))->all()));
    }

    /**
     * @template T
     *
     * @param  callable(Builder<ExactConnection>): T  $callback
     * @return T
     */
    private function using(callable $callback): mixed
    {
        $name = $this->config->get('exact-online.token_connection');
        $current = $this->database->connection($name);

        // SQLite allows one writer, so a second connection would wait for the transaction it is called from. Tests
        // usually run inside a transaction that has to see and roll back everything.
        if ($current->transactionLevel() === 0 || $current->getDriverName() === 'sqlite' || $this->app->runningUnitTests()) {
            return $callback(ExactConnection::on($name)->useWritePdo());
        }

        $config = $current->getConfig();
        // Eloquent saves a model through the connection its row says it came from.
        $config['name'] = self::SEPARATE;
        // A persistent connection would be the very session that holds the transaction.
        $config['options'] = [PDO::ATTR_PERSISTENT => false] + ($config['options'] ?? []);
        $this->database->connectUsing(self::SEPARATE, $config, force: true);

        try {
            return $callback(ExactConnection::on(self::SEPARATE));
        } finally {
            $this->database->purge(self::SEPARATE);
        }
    }
}
