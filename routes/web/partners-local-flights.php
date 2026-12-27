<?php

use App\Http\Controllers\LocalFlightController;
use App\Http\Controllers\OwnerDashboardController;
use App\Http\Controllers\PartnerNotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/plan/local-flights', [LocalFlightController::class, 'index'])->name('local-flights.index');
Route::middleware(['auth', 'traveler.verified'])->group(function () {
    Route::post('/owner/establishments', [\App\Http\Controllers\OwnerEstablishmentController::class, 'store'])->middleware('throttle:10,1')->name('owner.establishments.store');
    Route::post('/owner/workspace', [OwnerDashboardController::class, 'workspace'])->name('owner.workspace');
    Route::post('/owner/account', [\App\Http\Controllers\OwnerAccountController::class, 'update'])->middleware('throttle:10,1')->name('owner.account.update');
    Route::post('/owner/account/password', [\App\Http\Controllers\OwnerAccountController::class, 'password'])->middleware('throttle:5,1')->name('owner.account.password');
    Route::get('/owner/dashboard', [OwnerDashboardController::class, 'index'])->name('owner.dashboard');
    Route::get('/owner/report', [OwnerDashboardController::class, 'report'])->name('owner.report');
    Route::post('/owner/bookings/{booking}/complete', [OwnerDashboardController::class, 'complete'])->name('owner.booking.complete');
    Route::post('/owner/reviews/{review}/reply', [OwnerDashboardController::class, 'reply'])->name('owner.review.reply');
    Route::post('/owner/companies', [OwnerDashboardController::class, 'company'])->name('owner.company.store');
    Route::put('/owner/companies/{company}', [OwnerDashboardController::class, 'company'])->name('owner.company.update');
    Route::post('/owner/restaurants', [OwnerDashboardController::class, 'restaurant'])->name('owner.restaurant.store');
    Route::put('/owner/restaurants/{restaurant}', [OwnerDashboardController::class, 'restaurant'])->name('owner.restaurant.update');
    Route::post('/owner/flights', [OwnerDashboardController::class, 'flight'])->name('owner.flight.store');
    Route::put('/owner/flights/{flight}', [OwnerDashboardController::class, 'flight'])->name('owner.flight.update');
    Route::get('/notifications', [PartnerNotificationController::class, 'index'])->name('visit.notifications');
    Route::post('/notifications/preferences', [PartnerNotificationController::class, 'preferences'])->name('visit.notifications.preferences');
    Route::post('/notifications/read', [PartnerNotificationController::class, 'read'])->name('visit.notifications.read');
    Route::post('/local-flights/{flight}/checkout', [LocalFlightController::class, 'checkout'])->middleware('throttle:5,1')->name('local-flights.checkout');
    Route::get('/local-flight-payment/success', [LocalFlightController::class, 'success'])->name('local-flights.success');
    Route::get('/my/local-flights', [LocalFlightController::class, 'mine'])->name('local-flights.mine');
    Route::get('/my/local-flights/{booking}', [LocalFlightController::class, 'show'])->name('local-flights.booking');
    Route::post('/my/local-flights/{booking}/resume', [LocalFlightController::class, 'resume'])->middleware('throttle:5,1')->name('local-flights.resume');
    Route::post('/my/local-flights/{booking}/refresh', [LocalFlightController::class, 'refresh'])->middleware('throttle:10,1')->name('local-flights.refresh');
    Route::post('/my/local-flights/{booking}/cancel', [LocalFlightController::class, 'cancel'])->middleware('throttle:5,1')->name('local-flights.cancel');
    Route::post('/my/local-flights/{booking}/review', [LocalFlightController::class, 'review'])->middleware('throttle:5,1')->name('local-flights.review');
    Route::post('/my/local-flights/{booking}/abandon', [LocalFlightController::class, 'abandon'])->middleware('throttle:5,1')->name('local-flights.abandon');
});
