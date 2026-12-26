<?php

use Illuminate\Support\Facades\Route;

Route::get('/plan/hotels', [\App\Http\Controllers\HotelSearchController::class,'page'])->middleware('throttle:15,1')->name('public.catalog.hotels');
Route::get('/hotels/offers/{token}', [\App\Http\Controllers\HotelSearchController::class,'details'])->whereUuid('token')->name('hotels.details');
Route::middleware(['auth','traveler.verified'])->group(function () {
    Route::get('/my/hotels',[\App\Http\Controllers\HotelBookingController::class,'mine'])->name('hotels.mine');
    Route::post('/hotels/offers/{token}/checkout',[\App\Http\Controllers\HotelBookingController::class,'checkout'])->whereUuid('token')->middleware('throttle:5,1')->name('hotels.checkout');
    Route::get('/hotels/payment/success',[\App\Http\Controllers\HotelBookingController::class,'success'])->name('hotels.success');
    Route::get('/hotels/payment/cancel/{booking}',[\App\Http\Controllers\HotelBookingController::class,'show'])->name('hotels.payment.cancel');
    Route::get('/my/hotels/{booking}',[\App\Http\Controllers\HotelBookingController::class,'show'])->name('hotels.booking');
    Route::post('/my/hotels/{booking}/resume',[\App\Http\Controllers\HotelBookingController::class,'resume'])->middleware('throttle:5,1')->name('hotels.resume');
    Route::post('/my/hotels/{booking}/abandon',[\App\Http\Controllers\HotelBookingController::class,'abandon'])->middleware('throttle:5,1')->name('hotels.abandon');
    Route::post('/my/hotels/{booking}/refresh',[\App\Http\Controllers\HotelBookingController::class,'refresh'])->middleware('throttle:10,1')->name('hotels.refresh');
    Route::post('/my/hotels/{booking}/cancel-preview',[\App\Http\Controllers\HotelBookingController::class,'preview'])->middleware('throttle:10,1')->name('hotels.cancel.preview');
    Route::post('/my/hotels/{booking}/cancel',[\App\Http\Controllers\HotelBookingController::class,'cancel'])->middleware('throttle:5,1')->name('hotels.cancel');
    Route::get('/owner/hotels',[\App\Http\Controllers\OwnerHotelController::class,'index'])->name('owner.hotels');
    Route::post('/owner/apply',[\App\Http\Controllers\OwnerHotelController::class,'apply'])->name('owner.apply');
    Route::post('/owner/hotels',[\App\Http\Controllers\OwnerHotelController::class,'store'])->name('owner.hotels.store');
    Route::put('/owner/hotels/{hotel}',[\App\Http\Controllers\OwnerHotelController::class,'update'])->name('owner.hotels.update');
    Route::post('/owner/hotels/{hotel}/rooms',[\App\Http\Controllers\OwnerHotelController::class,'storeRoom'])->name('owner.rooms.store');
    Route::put('/owner/hotels/{hotel}/rooms/{room}',[\App\Http\Controllers\OwnerHotelController::class,'updateRoom'])->name('owner.rooms.update');
});
