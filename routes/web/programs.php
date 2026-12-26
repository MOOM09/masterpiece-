<?php

use Illuminate\Support\Facades\Route;

Route::get('/plan/tourism-programs',[\App\Http\Controllers\ProgramPublicController::class,'index'])->name('public.catalog.programs');
Route::get('/programs/{id}',[\App\Http\Controllers\ProgramPublicController::class,'show'])->whereNumber('id')->name('programs.show');
Route::middleware(['auth','traveler.verified'])->group(function(){
    Route::post('/programs/{id}/favorite',[\App\Http\Controllers\ProgramPublicController::class,'favorite'])->whereNumber('id')->name('programs.favorite');
    Route::get('/my/program-favorites',[\App\Http\Controllers\ProgramPublicController::class,'favorites'])->name('programs.favorites');
    Route::post('/program-departures/{departure}/checkout',[\App\Http\Controllers\ProgramBookingController::class,'checkout'])->middleware('throttle:5,1')->name('programs.checkout');
    Route::get('/program-payment/success',[\App\Http\Controllers\ProgramBookingController::class,'success'])->name('programs.success');
    Route::get('/my/programs',[\App\Http\Controllers\ProgramBookingController::class,'mine'])->name('programs.mine');
    Route::get('/my/programs/{booking}',[\App\Http\Controllers\ProgramBookingController::class,'show'])->name('programs.booking');
    Route::post('/my/programs/{booking}/resume',[\App\Http\Controllers\ProgramBookingController::class,'resume'])->middleware('throttle:5,1')->name('programs.resume');
    Route::post('/my/programs/{booking}/refresh',[\App\Http\Controllers\ProgramBookingController::class,'refresh'])->middleware('throttle:10,1')->name('programs.refresh');
    Route::post('/my/programs/{booking}/abandon',[\App\Http\Controllers\ProgramBookingController::class,'abandon'])->middleware('throttle:5,1')->name('programs.abandon');
    Route::post('/my/programs/{booking}/cancel',[\App\Http\Controllers\ProgramBookingController::class,'cancel'])->middleware('throttle:5,1')->name('programs.cancel');
    Route::post('/my/programs/{booking}/review',[\App\Http\Controllers\ProgramPublicController::class,'review'])->middleware('throttle:5,1')->name('programs.review');
});
Route::middleware('auth')->prefix('manage/programs')->group(function(){
    Route::get('/',[\App\Http\Controllers\ProgramManagerController::class,'index'])->name('programs.manage');
    Route::post('/companies',[\App\Http\Controllers\ProgramManagerController::class,'company'])->name('programs.company');
    Route::post('/',[\App\Http\Controllers\ProgramManagerController::class,'save'])->name('programs.store');
    Route::put('/{program}',[\App\Http\Controllers\ProgramManagerController::class,'save'])->name('programs.update');
    Route::post('/{program}/departures',[\App\Http\Controllers\ProgramManagerController::class,'departure'])->name('programs.departure');
    Route::put('/{program}/departures/{departure}',[\App\Http\Controllers\ProgramManagerController::class,'updateDeparture'])->name('programs.departure.update');
});
