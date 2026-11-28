<?php

use App\Http\Controllers\PublicCatalogController;
use App\Http\Controllers\CurrencyRateController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

$pages = [
    '/about' => 'about',
    '/about/geography' => 'about-geography',
    '/about/history' => 'about-history',
    '/about/governorates' => 'about-governorates',
    '/about/traditions' => 'about-traditions',
    '/about/cuisine' => 'about-cuisine',
    '/plan/getting-here' => 'plan-getting-here',
    '/plan/getting-around' => 'plan-getting-around',
    '/plan/tour-guides' => 'plan-tour-guides',
    '/plan/tour-guides/details' => 'plan-tour-guides-details',
    '/events' => 'events',
    '/events/details' => 'events-details',
    '/currency-converter' => 'currency-converter',
];
foreach ($pages as $uri => $view) {
    Route::view($uri, 'public.pages.'.$view)->name('public.'.$view);
}

$catalogs = [
    '/plan/hotels' => 'hotels',
    '/plan/tourism-companies' => 'companies',
    '/plan/tourism-programs' => 'programs',
    '/things-to-do/art-culture' => 'art',
    '/things-to-do/beaches' => 'beaches',
    '/things-to-do/family' => 'family',
    '/things-to-do/restaurants' => 'restaurants',
    '/things-to-do/historical-sites' => 'historical',
    '/things-to-do/shopping' => 'shopping',
    '/things-to-do/sports' => 'sports',
];
foreach ($catalogs as $uri => $catalog) {
    Route::get($uri, [PublicCatalogController::class, 'index'])
        ->defaults('catalog', $catalog)->name('public.catalog.'.$catalog);
}
Route::view('/things-to-do', 'public.pages.things-to-do')->name('public.things-to-do');
Route::get('/currency-rates/{resource}', CurrencyRateController::class)
    ->whereIn('resource', ['rates','codes'])->middleware('throttle:30,1')->name('public.currency-rates');

Route::get('/admin/dashboard', fn () => view('dashboard'))
    ->middleware(['auth','admin'])->name('dashboard');
Route::get('/dashboard', fn () => redirect()->route('dashboard'))
    ->middleware(['auth','admin']);

require __DIR__.'/auth.php';
require __DIR__.'/admin-auth.php';
require __DIR__.'/admin-web.php';

Route::get('/profile', fn () => view('auth.traveler-profile'))
    ->middleware(['auth','traveler.verified'])->name('traveler.profile');
