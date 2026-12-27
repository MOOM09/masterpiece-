<?php

use App\Http\Controllers\TouristChatController;
use Illuminate\Support\Facades\Route;

// Load feature routes in their original registration order.
require __DIR__.'/web/public.php';

Route::get('/admin/dashboard', \App\Http\Controllers\Admin\OverviewController::class)
    ->middleware(['auth', 'admin'])->name('dashboard');
Route::get('/dashboard', fn () => redirect()->route('dashboard'))
    ->middleware(['auth', 'admin']);

require __DIR__.'/auth.php';
require __DIR__.'/admin-auth.php';
require __DIR__.'/web/admin-ai.php';
require __DIR__.'/web/ai-history.php';
require __DIR__.'/admin-web.php';

require __DIR__.'/web/traveler-flights.php';
require __DIR__.'/web/hotels.php';
require __DIR__.'/web/programs.php';
require __DIR__.'/web/guides.php';
require __DIR__.'/web/partners-local-flights.php';
require __DIR__.'/web/localization.php';
require __DIR__.'/web/bookings.php';

Route::get('/ai-chat', [TouristChatController::class, 'index'])->name('ai.chat');
Route::post('/ai-chat', [TouristChatController::class, 'send'])->middleware('throttle:ai-send')->block(120, 5)->name('ai.chat.send');
Route::delete('/ai-chat', [TouristChatController::class, 'clear'])->middleware('throttle:ai-clear')->block(120, 5)->name('ai.chat.clear');

require __DIR__.'/web/owner-site-studio.php';

require __DIR__.'/web/owner-site-admin.php';

require __DIR__.'/web/owner-ai.php';
