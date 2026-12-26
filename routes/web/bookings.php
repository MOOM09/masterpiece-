<?php

use App\Http\Controllers\FlightCheckoutController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth','traveler.verified'])->group(function(){
    Route::get('/my/bookings',[\App\Http\Controllers\UnifiedBookingController::class,'index'])->name('bookings.index');
    Route::get('/my/bookings/{booking}',[\App\Http\Controllers\UnifiedBookingController::class,'show'])->name('bookings.show');
    Route::post('/my/bookings/{booking}/review',[\App\Http\Controllers\UnifiedBookingController::class,'review'])->middleware('throttle:5,1')->name('bookings.review');
    Route::get('/my/bookings/{booking}/invoice',[\App\Http\Controllers\UnifiedBookingController::class,'invoice'])->name('bookings.invoice');
    Route::post('/my/bookings/{booking}/cancel',[\App\Http\Controllers\UnifiedBookingController::class,'cancel'])->middleware('throttle:5,1')->name('bookings.cancel');
    Route::post('/my/bookings/{booking}/flight-refresh',[\App\Http\Controllers\FlightCheckoutController::class,'refreshBooking'])->middleware('throttle:10,1')->name('bookings.flight.refresh');
    Route::post('/my/bookings/{booking}/flight-abandon',[\App\Http\Controllers\FlightCheckoutController::class,'abandonBooking'])->middleware('throttle:5,1')->name('bookings.flight.abandon');
    Route::get('/my/favorites',[\App\Http\Controllers\UnifiedBookingController::class,'favorites'])->name('favorites.index');
    Route::post('/favorites/{kind}/{id}',[\App\Http\Controllers\UnifiedBookingController::class,'favorite'])->whereNumber('id')->name('favorites.toggle');
    Route::delete('/my/favorites/{favorite}',[\App\Http\Controllers\UnifiedBookingController::class,'removeFavorite'])->name('favorites.remove');
});
