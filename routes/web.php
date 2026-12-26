<?php

use Illuminate\Support\Facades\Route;

// Load feature routes in their original registration order.
require __DIR__.'/web/public.php';

Route::get('/admin/dashboard', fn () => view('dashboard'))
    ->middleware(['auth', 'admin'])->name('dashboard');
Route::get('/dashboard', fn () => redirect()->route('dashboard'))
    ->middleware(['auth', 'admin']);

require __DIR__.'/auth.php';
require __DIR__.'/admin-auth.php';
require __DIR__.'/admin-web.php';

require __DIR__.'/web/traveler-flights.php';
require __DIR__.'/web/hotels.php';
require __DIR__.'/web/programs.php';
require __DIR__.'/web/guides.php';
require __DIR__.'/web/partners-local-flights.php';
require __DIR__.'/web/localization.php';
require __DIR__.'/web/bookings.php';
