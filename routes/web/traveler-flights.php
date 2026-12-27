<?php

use App\Http\Controllers\FlightCheckoutController;
use Illuminate\Support\Facades\Route;

Route::get('/profile', fn () => view('auth.traveler-profile'))
    ->middleware(['auth', 'traveler.verified'])->name('traveler.profile');

Route::middleware(['auth', 'traveler.verified'])->group(function () {
    Route::post('/profile/avatar', [\App\Http\Controllers\ProfileController::class, 'avatar'])->middleware('throttle:5,1')->name('traveler.avatar');
    Route::post('/flights/checkout', [FlightCheckoutController::class, 'store'])->middleware('throttle:5,1')->name('flights.checkout');
    Route::get('/flights/payment/success', [FlightCheckoutController::class, 'success'])->name('flights.success');
    Route::get('/flights/payment/cancel', [FlightCheckoutController::class, 'cancel'])->name('flights.cancel');
});
