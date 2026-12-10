<?php

use App\Http\Controllers\PublicCatalogController;
use App\Http\Controllers\PublicContentController;
use App\Http\Controllers\CurrencyRateController;
use App\Http\Controllers\FlightCheckoutController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicContentController::class,'home'])->name('home');

$pages = [
    '/about' => 'about',
    '/about/geography' => 'about-geography',
    '/about/history' => 'about-history',
    '/currency-converter' => 'currency-converter',
];
foreach ($pages as $uri => $view) {
    Route::view($uri, 'public.pages.'.$view)->name('public.'.$view);
}

Route::get('/about/governorates', [PublicContentController::class,'governorates'])->name('public.about-governorates');
Route::get('/about/traditions', [PublicContentController::class,'traditions'])->name('public.about-traditions');
Route::get('/about/cuisine', [PublicContentController::class,'cuisine'])->name('public.about-cuisine');
Route::get('/plan/getting-here', [PublicContentController::class,'gettingHere'])->name('public.plan-getting-here');
Route::get('/plan/getting-around', [PublicContentController::class,'gettingAround'])->name('public.plan-getting-around');
Route::get('/plan/tour-guides', [PublicContentController::class,'guides'])->name('public.plan-tour-guides');
Route::get('/plan/tour-guides/details', [PublicContentController::class,'guide'])->name('public.plan-tour-guides-details');
Route::get('/events', [PublicContentController::class,'events'])->name('public.events');
Route::get('/events/details', [PublicContentController::class,'event'])->name('public.events-details');

$catalogs = [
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
Route::get('/discover/{kind}/{id}', [PublicCatalogController::class,'show'])->whereIn('kind',['hotel','restaurant','company','program','place'])->whereNumber('id')->name('public.catalog-detail');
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

Route::middleware(['auth','traveler.verified'])->group(function () {
    Route::post('/flights/checkout', [FlightCheckoutController::class,'store'])->middleware('throttle:5,1')->name('flights.checkout');
    Route::get('/flights/payment/success', [FlightCheckoutController::class,'success'])->name('flights.success');
    Route::get('/flights/payment/cancel', [FlightCheckoutController::class,'cancel'])->name('flights.cancel');
});

Route::get('/plan/hotels', [\App\Http\Controllers\HotelSearchController::class,'page'])->middleware('throttle:15,1')->name('public.catalog.hotels');
Route::get('/hotels/offers/{token}', [\App\Http\Controllers\HotelSearchController::class,'details'])->whereUuid('token')->name('hotels.details');
Route::middleware(['auth','traveler.verified'])->group(function () {
    Route::get('/my/hotels',[\App\Http\Controllers\HotelBookingController::class,'mine'])->name('hotels.mine');
    Route::post('/hotels/offers/{token}/checkout',[\App\Http\Controllers\HotelBookingController::class,'checkout'])->whereUuid('token')->middleware('throttle:5,1')->name('hotels.checkout');
    Route::get('/hotels/payment/success',[\App\Http\Controllers\HotelBookingController::class,'success'])->name('hotels.success');
    Route::get('/hotels/payment/cancel/{booking}',[\App\Http\Controllers\HotelBookingController::class,'show'])->name('hotels.payment.cancel');
    Route::get('/my/hotels/{booking}',[\App\Http\Controllers\HotelBookingController::class,'show'])->name('hotels.booking');
    Route::post('/my/hotels/{booking}/resume',[\App\Http\Controllers\HotelBookingController::class,'resume'])->middleware('throttle:5,1')->name('hotels.resume');
    Route::post('/my/hotels/{booking}/abandon',[\App\Http\Controllers\HotelBookingController::class,'abandon'])->middleware('throttle:5,1')->name('hotels.abandon');
    Route::post('/my/hotels/{booking}/refresh',[\App\Http\Controllers\HotelBookingController::class,'refresh'])->middleware('throttle:10,1')->name('hotels.refresh');
    Route::post('/my/hotels/{booking}/cancel-preview',[\App\Http\Controllers\HotelBookingController::class,'preview'])->middleware('throttle:10,1')->name('hotels.cancel.preview');
    Route::post('/my/hotels/{booking}/cancel',[\App\Http\Controllers\HotelBookingController::class,'cancel'])->middleware('throttle:5,1')->name('hotels.cancel');
    Route::get('/owner/hotels',[\App\Http\Controllers\OwnerHotelController::class,'index'])->name('owner.hotels');
    Route::post('/owner/apply',[\App\Http\Controllers\OwnerHotelController::class,'apply'])->name('owner.apply');
    Route::post('/owner/hotels',[\App\Http\Controllers\OwnerHotelController::class,'store'])->name('owner.hotels.store');
    Route::put('/owner/hotels/{hotel}',[\App\Http\Controllers\OwnerHotelController::class,'update'])->name('owner.hotels.update');
    Route::post('/owner/hotels/{hotel}/rooms',[\App\Http\Controllers\OwnerHotelController::class,'storeRoom'])->name('owner.rooms.store');
    Route::put('/owner/hotels/{hotel}/rooms/{room}',[\App\Http\Controllers\OwnerHotelController::class,'updateRoom'])->name('owner.rooms.update');
});
