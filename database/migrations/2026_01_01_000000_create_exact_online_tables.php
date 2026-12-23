<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exact_online_connections', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->unsignedInteger('division')->nullable()->index();
            $table->text('access_token');
            $table->text('refresh_token');
            // Not a timestamp: older MySQL and MariaDB versions reset the first one on every update.
            $table->dateTime('expires_at');
            $table->timestamps();
        });

        Schema::create('exact_online_sync_cursors', function (Blueprint $table): void {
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
        Schema::dropIfExists('exact_online_sync_cursors');
        Schema::dropIfExists('exact_online_connections');
    }
};
