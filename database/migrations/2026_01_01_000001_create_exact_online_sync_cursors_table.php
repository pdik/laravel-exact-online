<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Pdik\ExactOnline\Models\ExactSyncCursor;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create((new ExactSyncCursor)->getTable(), function (Blueprint $table): void {
            $table->id();
            $table->string('connection', 150);
            $table->unsignedInteger('division');
            $table->string('stream', 100);
            $table->unsignedBigInteger('timestamp');
            $table->timestamps();
            $table->unique(['connection', 'division', 'stream'], 'exact_online_sync_cursors_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists((new ExactSyncCursor)->getTable());
    }
};
