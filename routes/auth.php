<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\TravelerVerificationController;
use Illuminate\Support\Facades\Route;

Route::get('owner/login', [AuthenticatedSessionController::class, 'ownerLogin'])->name('owner.login');
Route::post('owner/switch', [AuthenticatedSessionController::class, 'switchToOwner'])->middleware('auth')->name('owner.switch');

Route::middleware('guest')->group(function () {
    Route::post('owner/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:web-login')->name('owner.login.store');
    Route::get('owner/register', [RegisteredUserController::class, 'create'])->name('owner.register');
    Route::post('owner/register', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1')->name('owner.register.store');
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:web-login');
    Route::get('sign-in', fn () => redirect()->route('login'))->name('sign-in');
    Route::get('sign-up', fn () => redirect()->route('register'))->name('sign-up');
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1');
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->middleware('throttle:5,1')->name('password.email');
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->middleware('throttle:5,1')->name('password.store');
    Route::get('verify-account', [TravelerVerificationController::class, 'show'])->name('traveler.verify');
    Route::post('verify-account/{channel}/send', [TravelerVerificationController::class, 'send'])->whereIn('channel', ['email', 'phone'])->middleware('throttle:5,10')->name('traveler.verify.send');
    Route::post('verify-account/{channel}', [TravelerVerificationController::class, 'verify'])->whereIn('channel', ['email', 'phone'])->middleware('throttle:15,10')->name('traveler.verify.check');
});
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');
