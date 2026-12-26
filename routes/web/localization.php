<?php

use App\Http\Controllers\LocalizationController;
use Illuminate\Support\Facades\Route;

Route::post('/language', [LocalizationController::class, 'language'])->name('visit.language');
Route::middleware('auth')->group(function () {
    Route::get('/translations', [LocalizationController::class, 'index'])->name('translations.index');
    Route::put('/translations/{kind}/{id}', [LocalizationController::class, 'update'])->whereNumber('id')->middleware('throttle:30,1')->name('translations.update');
});
