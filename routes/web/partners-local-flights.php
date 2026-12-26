<?php

use Illuminate\Support\Facades\Route;

Route::get('/plan/local-flights',[\App\Http\Controllers\LocalFlightController::class,'index'])->name('local-flights.index');
Route::middleware(['auth','traveler.verified'])->group(function(){
    Route::get('/owner/dashboard',[\App\Http\Controllers\OwnerDashboardController::class,'index'])->name('owner.dashboard');
    Route::get('/owner/report',[\App\Http\Controllers\OwnerDashboardController::class,'report'])->name('owner.report');
    Route::post('/owner/bookings/{booking}/complete',[\App\Http\Controllers\OwnerDashboardController::class,'complete'])->name('owner.booking.complete');
    Route::post('/owner/reviews/{review}/reply',[\App\Http\Controllers\OwnerDashboardController::class,'reply'])->name('owner.review.reply');
    Route::post('/owner/companies',[\App\Http\Controllers\OwnerDashboardController::class,'company'])->name('owner.company.store');
    Route::put('/owner/companies/{company}',[\App\Http\Controllers\OwnerDashboardController::class,'company'])->name('owner.company.update');
    Route::post('/owner/restaurants',[\App\Http\Controllers\OwnerDashboardController::class,'restaurant'])->name('owner.restaurant.store');
    Route::put('/owner/restaurants/{restaurant}',[\App\Http\Controllers\OwnerDashboardController::class,'restaurant'])->name('owner.restaurant.update');
    Route::post('/owner/flights',[\App\Http\Controllers\OwnerDashboardController::class,'flight'])->name('owner.flight.store');
    Route::put('/owner/flights/{flight}',[\App\Http\Controllers\OwnerDashboardController::class,'flight'])->name('owner.flight.update');
    Route::get('/notifications',[\App\Http\Controllers\PartnerNotificationController::class,'index'])->name('visit.notifications');
    Route::post('/notifications/preferences',[\App\Http\Controllers\PartnerNotificationController::class,'preferences'])->name('visit.notifications.preferences');
    Route::post('/notifications/read',[\App\Http\Controllers\PartnerNotificationController::class,'read'])->name('visit.notifications.read');
    Route::post('/local-flights/{flight}/checkout',[\App\Http\Controllers\LocalFlightController::class,'checkout'])->middleware('throttle:5,1')->name('local-flights.checkout');
    Route::get('/local-flight-payment/success',[\App\Http\Controllers\LocalFlightController::class,'success'])->name('local-flights.success');
    Route::get('/my/local-flights',[\App\Http\Controllers\LocalFlightController::class,'mine'])->name('local-flights.mine');
    Route::get('/my/local-flights/{booking}',[\App\Http\Controllers\LocalFlightController::class,'show'])->name('local-flights.booking');
    Route::post('/my/local-flights/{booking}/resume',[\App\Http\Controllers\LocalFlightController::class,'resume'])->middleware('throttle:5,1')->name('local-flights.resume');
    Route::post('/my/local-flights/{booking}/refresh',[\App\Http\Controllers\LocalFlightController::class,'refresh'])->middleware('throttle:10,1')->name('local-flights.refresh');
    Route::post('/my/local-flights/{booking}/cancel',[\App\Http\Controllers\LocalFlightController::class,'cancel'])->middleware('throttle:5,1')->name('local-flights.cancel');
    Route::post('/my/local-flights/{booking}/review',[\App\Http\Controllers\LocalFlightController::class,'review'])->middleware('throttle:5,1')->name('local-flights.review');
    Route::post('/my/local-flights/{booking}/abandon',[\App\Http\Controllers\LocalFlightController::class,'abandon'])->middleware('throttle:5,1')->name('local-flights.abandon');
});
