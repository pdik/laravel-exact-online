<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Models;

use Illuminate\Database\Eloquent\Model;

class ExactSyncCursor extends Model
{
    protected $guarded = [];

    public function getTable(): string
    {
        return config('exact-online.tables.sync_cursors') ?? 'exact_online_sync_cursors';
    }
}
