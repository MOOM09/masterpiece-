<?php

use App\Http\Controllers\Admin\AdminChatController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])
    ->prefix('admin/ai-chat')
    ->name('admin.ai.')
    ->controller(AdminChatController::class)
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
