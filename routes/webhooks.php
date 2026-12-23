<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Pdik\ExactOnline\Http\Controllers\WebhookController;

Route::post(config('exact-online.webhooks.path', 'exact-online/webhook').'/{connection?}', WebhookController::class)
    ->middleware(config('exact-online.webhooks.middleware', []))
    ->name('exact-online.webhook');
