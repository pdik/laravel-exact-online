<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Settings;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Database\DatabaseManager;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Carbon;
use Pdik\ExactOnline\Contracts\SettingsStore;
use Pdik\ExactOnline\Support\OutsideTransaction;

/**
 * Any table with a key and a value column, described in exact-online.settings.
 */
final class DatabaseSettings implements SettingsStore
{
    private bool $outside = false;

    public function __construct(
        private readonly DatabaseManager $database,
        private readonly Repository $config,
        private readonly OutsideTransaction $transaction,
    ) {}

    /**
     * A copy whose changes survive a rollback by the caller, as tokens need.
     */
    public function outsideTransactions(): self
    {
        $copy = clone $this;
        $copy->outside = true;

        return $copy;
    }

    public function get(string $key): ?string
    {
        $value = $this->using(fn (Builder $query): mixed => $query->where($this->column('key'), $key)->value($this->column('value')));

        return $value === null ? null : $this->decode($value);
    }

    public function put(string $key, string $value): void
    {
        $value = $this->option('json', false) ? json_encode($value, JSON_THROW_ON_ERROR) : $value;

        $this->using(fn (Builder $query): bool => $query->updateOrInsert(
            [$this->column('key') => $key] + $this->attributes(),
            fn (bool $exists): array => [$this->column('value') => $value] + match (true) {
                ! $this->option('timestamps', true) => [],
                $exists => ['updated_at' => Carbon::now()],
                default => ['created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            },
        ));
    }

    public function forget(string $key): void
    {
        $this->using(fn (Builder $query): int => $query->where($this->column('key'), $key)->delete());
    }

    public function startingWith(string $prefix): array
    {
        $rows = $this->using(fn (Builder $query): array => $query
            ->where($this->column('key'), 'like', $prefix.'%')
            ->pluck($this->column('value'), $this->column('key'))->all());

        // An underscore or percent sign in the prefix matches too much.
        return array_map($this->decode(...), array_filter($rows, fn (int|string $key): bool => str_starts_with((string) $key, $prefix), ARRAY_FILTER_USE_KEY));
    }

    /**
     * @template T
     *
     * @param  callable(Builder): T  $callback
     * @return T
     */
    private function using(callable $callback): mixed
    {
        $run = fn (?string $connection): mixed => $callback(
            $this->database->connection($connection)->table((string) $this->option('table', 'settings'))->useWritePdo()->where($this->attributes())
        );
        $connection = $this->option('connection');

        return $this->outside ? $this->transaction->run($connection, $run) : $run($connection);
    }

    private function decode(mixed $value): string
    {
        return (string) ($this->option('json', false) ? json_decode((string) $value) : $value);
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(): array
    {
        return (array) $this->option('attributes', []);
    }

    private function column(string $name): string
    {
        return (string) $this->option($name, $name);
    }

    private function option(string $name, mixed $default = null): mixed
    {
        return $this->config->get("exact-online.settings.{$name}") ?? $default;
    }
}
