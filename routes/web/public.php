<?php

use App\Http\Controllers\CurrencyRateController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\PublicCatalogController;
use App\Http\Controllers\PublicContentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicContentController::class, 'home'])->name('home');

$pages = [
    '/about' => 'about',
    '/about/geography' => 'about-geography',
    '/about/history' => 'about-history',
    '/currency-converter' => 'currency-converter',
];
foreach ($pages as $uri => $view) {
    Route::view($uri, 'public.pages.'.$view)->name('public.'.$view);
}

Route::get('/about/governorates', [PublicContentController::class, 'governorates'])->name('public.about-governorates');
Route::get('/about/traditions', [PublicContentController::class, 'traditions'])->name('public.about-traditions');
Route::get('/about/cuisine', [PublicContentController::class, 'cuisine'])->name('public.about-cuisine');
Route::get('/plan/getting-here', [PublicContentController::class, 'gettingHere'])->name('public.plan-getting-here');
Route::get('/plan/getting-around', [PublicContentController::class, 'gettingAround'])->name('public.plan-getting-around');
Route::get('/plan/tour-guides', [GuideController::class, 'index'])->name('public.plan-tour-guides');
Route::get('/plan/tour-guides/details', [GuideController::class, 'show'])->name('public.plan-tour-guides-details');
Route::get('/events', [PublicContentController::class, 'events'])->name('public.events');
Route::get('/events/details', [PublicContentController::class, 'event'])->name('public.events-details');

$catalogs = [
    '/plan/tourism-companies' => 'companies',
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
Route::get('/discover/{kind}/{id}', [PublicCatalogController::class, 'show'])->whereIn('kind', ['hotel', 'restaurant', 'company', 'program', 'place'])->whereNumber('id')->name('public.catalog-detail');
Route::view('/things-to-do', 'public.pages.things-to-do')->name('public.things-to-do');
Route::get('/currency-rates/{resource}', CurrencyRateController::class)
    ->whereIn('resource', ['rates', 'codes'])->middleware('throttle:30,1')->name('public.currency-rates');

Route::get('/ai/landmark', [\App\Http\Controllers\LandmarkRecognitionController::class, 'index'])->name('public.landmark');
Route::post('/ai/landmark', [\App\Http\Controllers\LandmarkRecognitionController::class, 'recognize'])->middleware('throttle:5,1')->name('public.landmark.recognize');
Route::post('/ai/landmark/ask', [\App\Http\Controllers\LandmarkRecognitionController::class, 'ask'])->middleware('throttle:5,1')->name('public.landmark.ask');
Route::post('/ai/landmark/transcribe', [\App\Http\Controllers\GuideVoiceController::class, 'transcribe'])->middleware('throttle:6,1')->name('public.landmark.transcribe');
Route::post('/ai/landmark/speak', [\App\Http\Controllers\GuideVoiceController::class, 'speak'])->middleware('throttle:6,1')->name('public.landmark.speak');
