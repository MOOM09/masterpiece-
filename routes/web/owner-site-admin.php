<?php

use App\Http\Controllers\Admin\OwnerSiteManagementController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])
    ->prefix('admin/owner-sites')
    ->name('admin.owner-sites.')
    ->controller(OwnerSiteManagementController::class)
    ->group(function () {
        Route::get('/manage', 'index')->name('index');
        Route::post('/{website}/toggle', 'toggle')
            ->whereNumber('website')->name('toggle');
        Route::post('/{website}/renew', 'renew')
            ->whereNumber('website')
            ->middleware('throttle:10,1')->name('renew');
    });
