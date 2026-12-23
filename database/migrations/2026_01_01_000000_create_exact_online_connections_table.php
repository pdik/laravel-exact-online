<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Pdik\ExactOnline\Models\ExactConnection;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create((new ExactConnection)->getTable(), function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->unsignedInteger('division')->nullable()->index();
            $table->text('access_token');
            $table->text('refresh_token');
            // Not a timestamp: older MySQL and MariaDB versions reset the first one on every update.
            $table->dateTime('expires_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists((new ExactConnection)->getTable());
    }
};
