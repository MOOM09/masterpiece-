<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth','traveler.verified'])->group(function(){
    Route::get('/guide/dashboard',[\App\Http\Controllers\GuideController::class,'dashboard'])->name('guides.dashboard');
    Route::post('/guide/apply',[\App\Http\Controllers\GuideController::class,'apply'])->middleware('throttle:5,1')->name('guides.apply');
    Route::post('/guides/{guide}/request',[\App\Http\Controllers\GuideBookingController::class,'requestBooking'])->middleware('throttle:5,1')->name('guides.request');
    Route::get('/my/guides',[\App\Http\Controllers\GuideBookingController::class,'mine'])->name('guides.mine');
    Route::get('/my/guides/{booking}',[\App\Http\Controllers\GuideBookingController::class,'show'])->name('guides.booking');
    Route::get('/guide-payment/success',[\App\Http\Controllers\GuideBookingController::class,'success'])->name('guides.success');
    Route::post('/my/guides/{booking}/pay',[\App\Http\Controllers\GuideBookingController::class,'resume'])->middleware('throttle:5,1')->name('guides.resume');
    Route::post('/my/guides/{booking}/refresh',[\App\Http\Controllers\GuideBookingController::class,'refresh'])->middleware('throttle:10,1')->name('guides.refresh');
    Route::post('/my/guides/{booking}/abandon',[\App\Http\Controllers\GuideBookingController::class,'abandon'])->middleware('throttle:5,1')->name('guides.abandon');
    Route::post('/my/guides/{booking}/withdraw',[\App\Http\Controllers\GuideBookingController::class,'withdraw'])->middleware('throttle:5,1')->name('guides.withdraw');
    Route::post('/my/guides/{booking}/cancel',[\App\Http\Controllers\GuideBookingController::class,'cancel'])->middleware('throttle:5,1')->name('guides.cancel');
    Route::post('/my/guides/{booking}/review',[\App\Http\Controllers\GuideController::class,'review'])->middleware('throttle:5,1')->name('guides.review');
    Route::post('/guides/{guide}/favorite',[\App\Http\Controllers\GuideController::class,'favorite'])->name('guides.favorite');
    Route::get('/my/guide-favorites',[\App\Http\Controllers\GuideController::class,'favorites'])->name('guides.favorites');
});
Route::post('/guide/requests/{booking}/decision',[\App\Http\Controllers\GuideBookingController::class,'decision'])->middleware(['auth','throttle:20,1'])->name('guides.decision');
Route::middleware(['auth','admin'])->prefix('guide-verification')->group(function(){
    Route::get('/',[\App\Http\Controllers\GuideController::class,'admin'])->name('guides.admin');
    Route::get('/{guide}/license',[\App\Http\Controllers\GuideController::class,'license'])->name('guides.license');
    Route::post('/{guide}/approve',[\App\Http\Controllers\GuideController::class,'approve'])->name('guides.approve');
});
