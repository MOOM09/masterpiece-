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
            ->middleware('throttle:15,1')
            ->name('statistics');

        Route::post('/', 'send')
            ->middleware('throttle:5,1')
            ->block(120, 5)
            ->name('send');

        Route::delete('/', 'clear')
            ->middleware('throttle:10,1')
            ->block(120, 5)
            ->name('clear');
    });
