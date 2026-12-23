<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Pdik\ExactOnline\Http\Controllers\OAuthController;

Route::middleware(config('exact-online.oauth.middleware', ['web', 'auth']))
    ->prefix(config('exact-online.oauth.prefix', 'exact-online'))
    ->group(function (): void {
        Route::get('connect', [OAuthController::class, 'connect'])->name('exact-online.connect');
        Route::get('callback', [OAuthController::class, 'callback'])->name('exact-online.callback');
    });
