<?php

use App\Http\Controllers\ProgramBookingController;
use App\Http\Controllers\ProgramManagerController;
use App\Http\Controllers\ProgramPublicController;
use Illuminate\Support\Facades\Route;

Route::get('/plan/tourism-programs', [ProgramPublicController::class, 'index'])->name('public.catalog.programs');
Route::get('/programs/{id}', [ProgramPublicController::class, 'show'])->whereNumber('id')->name('programs.show');
Route::middleware(['auth', 'traveler.verified'])->group(function () {
    Route::post('/programs/{id}/favorite', [ProgramPublicController::class, 'favorite'])->whereNumber('id')->name('programs.favorite');
    Route::get('/my/program-favorites', [ProgramPublicController::class, 'favorites'])->name('programs.favorites');
    Route::post('/program-departures/{departure}/checkout', [ProgramBookingController::class, 'checkout'])->middleware('throttle:5,1')->name('programs.checkout');
    Route::get('/program-payment/success', [ProgramBookingController::class, 'success'])->name('programs.success');
    Route::get('/my/programs', [ProgramBookingController::class, 'mine'])->name('programs.mine');
    Route::get('/my/programs/{booking}', [ProgramBookingController::class, 'show'])->name('programs.booking');
    Route::post('/my/programs/{booking}/resume', [ProgramBookingController::class, 'resume'])->middleware('throttle:5,1')->name('programs.resume');
    Route::post('/my/programs/{booking}/refresh', [ProgramBookingController::class, 'refresh'])->middleware('throttle:10,1')->name('programs.refresh');
    Route::post('/my/programs/{booking}/abandon', [ProgramBookingController::class, 'abandon'])->middleware('throttle:5,1')->name('programs.abandon');
    Route::post('/my/programs/{booking}/cancel', [ProgramBookingController::class, 'cancel'])->middleware('throttle:5,1')->name('programs.cancel');
    Route::post('/my/programs/{booking}/review', [ProgramPublicController::class, 'review'])->middleware('throttle:5,1')->name('programs.review');
});
Route::middleware('auth')->prefix('manage/programs')->group(function () {
    Route::get('/', [ProgramManagerController::class, 'index'])->name('programs.manage');
    Route::post('/companies', [ProgramManagerController::class, 'company'])->name('programs.company');
    Route::post('/', [ProgramManagerController::class, 'save'])->name('programs.store');
    Route::put('/{program}', [ProgramManagerController::class, 'save'])->name('programs.update');
    Route::post('/{program}/departures', [ProgramManagerController::class, 'departure'])->name('programs.departure');
    Route::put('/{program}/departures/{departure}', [ProgramManagerController::class, 'updateDeparture'])->name('programs.departure.update');
});
