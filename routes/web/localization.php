<?php

use Illuminate\Support\Facades\Route;

Route::post('/language',[\App\Http\Controllers\LocalizationController::class,'language'])->name('visit.language');
Route::middleware('auth')->group(function(){
    Route::get('/translations',[\App\Http\Controllers\LocalizationController::class,'index'])->name('translations.index');
    Route::put('/translations/{kind}/{id}',[\App\Http\Controllers\LocalizationController::class,'update'])->whereNumber('id')->middleware('throttle:30,1')->name('translations.update');
});
