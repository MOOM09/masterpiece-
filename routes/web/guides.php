<?php

use App\Http\Controllers\GuideBookingController;
use App\Http\Controllers\GuideController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'traveler.verified'])->group(function () {
    Route::get('/guide/dashboard', [GuideController::class, 'dashboard'])->name('guides.dashboard');
    Route::post('/guide/apply', [GuideController::class, 'apply'])->middleware('throttle:5,1')->name('guides.apply');
    Route::post('/guides/{guide}/request', [GuideBookingController::class, 'requestBooking'])->middleware('throttle:5,1')->name('guides.request');
    Route::get('/my/guides', [GuideBookingController::class, 'mine'])->name('guides.mine');
    Route::get('/my/guides/{booking}', [GuideBookingController::class, 'show'])->name('guides.booking');
    Route::get('/guide-payment/success', [GuideBookingController::class, 'success'])->name('guides.success');
    Route::post('/my/guides/{booking}/pay', [GuideBookingController::class, 'resume'])->middleware('throttle:5,1')->name('guides.resume');
    Route::post('/my/guides/{booking}/refresh', [GuideBookingController::class, 'refresh'])->middleware('throttle:10,1')->name('guides.refresh');
    Route::post('/my/guides/{booking}/abandon', [GuideBookingController::class, 'abandon'])->middleware('throttle:5,1')->name('guides.abandon');
    Route::post('/my/guides/{booking}/withdraw', [GuideBookingController::class, 'withdraw'])->middleware('throttle:5,1')->name('guides.withdraw');
    Route::post('/my/guides/{booking}/cancel', [GuideBookingController::class, 'cancel'])->middleware('throttle:5,1')->name('guides.cancel');
    Route::post('/my/guides/{booking}/review', [GuideController::class, 'review'])->middleware('throttle:5,1')->name('guides.review');
    Route::post('/guides/{guide}/favorite', [GuideController::class, 'favorite'])->name('guides.favorite');
    Route::get('/my/guide-favorites', [GuideController::class, 'favorites'])->name('guides.favorites');
});
Route::post('/guide/requests/{booking}/decision', [GuideBookingController::class, 'decision'])->middleware(['auth', 'throttle:20,1'])->name('guides.decision');
Route::middleware(['auth', 'admin'])->prefix('guide-verification')->group(function () {
    Route::get('/', [GuideController::class, 'admin'])->name('guides.admin');
    Route::get('/{guide}/license', [GuideController::class, 'license'])->name('guides.license');
    Route::post('/{guide}/approve', [GuideController::class, 'approve'])->name('guides.approve');
});
