<?php

use App\Http\Controllers\HotelBookingController;
use App\Http\Controllers\HotelSearchController;
use App\Http\Controllers\OwnerHotelController;
use Illuminate\Support\Facades\Route;

Route::get('/plan/hotels', [HotelSearchController::class, 'page'])->middleware('throttle:15,1')->name('public.catalog.hotels');
Route::get('/hotels/offers/{token}', [HotelSearchController::class, 'details'])->whereUuid('token')->name('hotels.details');
Route::middleware(['auth', 'traveler.verified'])->group(function () {
    Route::get('/my/hotels', [HotelBookingController::class, 'mine'])->name('hotels.mine');
    Route::post('/hotels/offers/{token}/checkout', [HotelBookingController::class, 'checkout'])->whereUuid('token')->middleware('throttle:5,1')->name('hotels.checkout');
    Route::get('/hotels/payment/success', [HotelBookingController::class, 'success'])->name('hotels.success');
    Route::get('/hotels/payment/cancel/{booking}', [HotelBookingController::class, 'show'])->name('hotels.payment.cancel');
    Route::get('/my/hotels/{booking}', [HotelBookingController::class, 'show'])->name('hotels.booking');
    Route::post('/my/hotels/{booking}/resume', [HotelBookingController::class, 'resume'])->middleware('throttle:5,1')->name('hotels.resume');
    Route::post('/my/hotels/{booking}/abandon', [HotelBookingController::class, 'abandon'])->middleware('throttle:5,1')->name('hotels.abandon');
    Route::post('/my/hotels/{booking}/refresh', [HotelBookingController::class, 'refresh'])->middleware('throttle:10,1')->name('hotels.refresh');
    Route::post('/my/hotels/{booking}/cancel-preview', [HotelBookingController::class, 'preview'])->middleware('throttle:10,1')->name('hotels.cancel.preview');
    Route::post('/my/hotels/{booking}/cancel', [HotelBookingController::class, 'cancel'])->middleware('throttle:5,1')->name('hotels.cancel');
    Route::get('/owner/hotels', [OwnerHotelController::class, 'index'])->name('owner.hotels');
    Route::post('/owner/apply', [OwnerHotelController::class, 'apply'])->name('owner.apply');
    Route::post('/owner/hotels', [OwnerHotelController::class, 'store'])->name('owner.hotels.store');
    Route::put('/owner/hotels/{hotel}', [OwnerHotelController::class, 'update'])->name('owner.hotels.update');
    Route::post('/owner/hotels/{hotel}/rooms', [OwnerHotelController::class, 'storeRoom'])->name('owner.rooms.store');
    Route::put('/owner/hotels/{hotel}/rooms/{room}', [OwnerHotelController::class, 'updateRoom'])->name('owner.rooms.update');
});
