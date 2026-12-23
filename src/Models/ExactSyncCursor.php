<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Models;

use Illuminate\Database\Eloquent\Model;

class ExactSyncCursor extends Model
{
    protected $table = 'exact_online_sync_cursors';

    protected $guarded = [];
}
