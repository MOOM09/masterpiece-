<?php

use App\Http\Controllers\OwnerSiteStudioController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'traveler.verified'])
    ->prefix('owner/site-studio')
    ->name('owner.site-studio.')
    ->controller(OwnerSiteStudioController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('/', 'update')->name('update');
        Route::patch('/sections/{section}', 'section')
            ->whereNumber('section')->name('section');
        Route::delete('/sections/{section}/images/{index}', 'deleteImage')
            ->whereNumber(['section', 'index'])->name('image.delete');
        Route::post('/generate', 'generate')
            ->middleware('throttle:3,1')->name('generate');
        Route::get('/preview', 'preview')->name('preview');
        Route::post('/publish', 'publish')->name('publish');
        Route::post('/unpublish', 'unpublish')->name('unpublish');
    });

Route::middleware(['auth', 'traveler.verified'])->group(function () {
    Route::post('/owner/site-studio/payment', [\App\Http\Controllers\WebsitePaymentController::class, 'checkout'])->middleware('throttle:5,1')->name('owner.site-studio.payment');
    Route::get('/owner/site-studio/payment/success', [\App\Http\Controllers\WebsitePaymentController::class, 'success'])->name('owner.site-studio.payment.success');
});

Route::get('/sites/{slug}', [OwnerSiteStudioController::class, 'show'])
    ->name('owner-sites.show');
