<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property int|null $division
 * @property string $access_token
 * @property string $refresh_token
 * @property CarbonImmutable $expires_at
 */
class ExactConnection extends Model
{
    protected $guarded = [];

    protected $hidden = ['access_token', 'refresh_token'];

    protected function casts(): array
    {
        return [
            'division' => 'integer',
            'access_token' => 'encrypted',
            'refresh_token' => 'encrypted',
            'expires_at' => 'immutable_datetime',
        ];
    }

    public function getTable(): string
    {
        return config('exact-online.tables.connections') ?? 'exact_online_connections';
    }
}
