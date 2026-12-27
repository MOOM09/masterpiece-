<?php

use App\Http\Controllers\ChatHistoryController;
use Illuminate\Support\Facades\Route;

foreach ([
    ['ai-chat', 'tourist', []],
    ['owner/ai-chat', 'owner', ['auth', 'traveler.verified']],
    ['admin/ai-chat', 'admin', ['auth', 'admin']],
] as [$prefix, $scope, $middleware]) {
    Route::prefix($prefix.'/conversations')->name('chat-history.'.$scope.'.')
        ->middleware([...$middleware, 'throttle:ai-history'])
        ->controller(ChatHistoryController::class)->group(function () use ($scope) {
            Route::get('/', 'index')->defaults('scope', $scope)->block(120, 5)->name('index');
            Route::post('/', 'store')->defaults('scope', $scope)->block(120, 5)->name('store');
            Route::get('/{id}', 'show')->whereUuid('id')->defaults('scope', $scope)->block(120, 5)->name('show');
            Route::patch('/{id}', 'update')->whereUuid('id')->defaults('scope', $scope)->block(120, 5)->name('update');
            Route::delete('/{id}', 'destroy')->whereUuid('id')->defaults('scope', $scope)->block(120, 5)->name('destroy');
        });
}
