<?php

use App\Http\Controllers\Auth\AdminSessionController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminSessionController::class, 'create'])->name('login');
        Route::post('/login', [AdminSessionController::class, 'store'])->name('login.store');
        Route::get('/sign-in', fn () => redirect()->route('admin.login'))->name('sign-in');
    });
    Route::post('/logout', [AdminSessionController::class, 'destroy'])
        ->middleware('auth')->name('logout');
});
