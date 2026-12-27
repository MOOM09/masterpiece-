<?php

use App\Http\Controllers\FlightCheckoutController;
use App\Http\Controllers\RestaurantBookingController;
use App\Http\Controllers\UnifiedBookingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'traveler.verified'])->group(function () {
    Route::post('/restaurants/{restaurant}/checkout', [RestaurantBookingController::class, 'checkout'])->middleware('throttle:5,1')->name('restaurants.checkout');
    Route::get('/restaurant-payment/success', [RestaurantBookingController::class, 'success'])->name('restaurants.success');
    Route::post('/my/bookings/{booking}/restaurant-resume', [RestaurantBookingController::class, 'resume'])->middleware('throttle:5,1')->name('restaurants.resume');
    Route::post('/my/bookings/{booking}/restaurant-refresh', [RestaurantBookingController::class, 'refresh'])->middleware('throttle:10,1')->name('restaurants.refresh');
    Route::post('/my/bookings/{booking}/restaurant-abandon', [RestaurantBookingController::class, 'abandon'])->middleware('throttle:5,1')->name('restaurants.abandon');
    Route::post('/owner/restaurants/{restaurant}/reservations', [RestaurantBookingController::class, 'settings'])->middleware('throttle:10,1')->name('owner.restaurant.reservations');
    Route::get('/my/bookings', [UnifiedBookingController::class, 'index'])->name('bookings.index');
    Route::get('/my/bookings/{booking}', [UnifiedBookingController::class, 'show'])->name('bookings.show');
    Route::post('/my/bookings/{booking}/review', [UnifiedBookingController::class, 'review'])->middleware('throttle:5,1')->name('bookings.review');
    Route::get('/my/bookings/{booking}/invoice', [UnifiedBookingController::class, 'invoice'])->name('bookings.invoice');
    Route::post('/my/bookings/{booking}/cancel', [UnifiedBookingController::class, 'cancel'])->middleware('throttle:5,1')->name('bookings.cancel');
    Route::post('/my/bookings/{booking}/flight-refresh', [FlightCheckoutController::class, 'refreshBooking'])->middleware('throttle:10,1')->name('bookings.flight.refresh');
    Route::post('/my/bookings/{booking}/flight-abandon', [FlightCheckoutController::class, 'abandonBooking'])->middleware('throttle:5,1')->name('bookings.flight.abandon');
    Route::get('/my/favorites', [UnifiedBookingController::class, 'favorites'])->name('favorites.index');
    Route::post('/favorites/{kind}/{id}', [UnifiedBookingController::class, 'favorite'])->whereNumber('id')->name('favorites.toggle');
    Route::delete('/my/favorites/{favorite}', [UnifiedBookingController::class, 'removeFavorite'])->name('favorites.remove');
});
