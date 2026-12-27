<?php

use App\Http\Controllers\OwnerChatController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'traveler.verified'])
    ->prefix('owner/ai-chat')
    ->name('owner.ai.')
    ->controller(OwnerChatController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');

        Route::get('/statistics', 'statistics')
            ->middleware('throttle:ai-statistics')
            ->name('statistics');

        Route::post('/', 'send')
            ->middleware('throttle:ai-send')
            ->block(120, 5)
            ->name('send');

        Route::delete('/', 'clear')
            ->middleware('throttle:ai-clear')
            ->block(120, 5)
            ->name('clear');
    });
