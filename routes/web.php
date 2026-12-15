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
Route::get('/plan/tour-guides', [\App\Http\Controllers\GuideController::class,'index'])->name('public.plan-tour-guides');
Route::get('/plan/tour-guides/details', [\App\Http\Controllers\GuideController::class,'show'])->name('public.plan-tour-guides-details');
Route::get('/events', [PublicContentController::class,'events'])->name('public.events');
Route::get('/events/details', [PublicContentController::class,'event'])->name('public.events-details');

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

Route::middleware(['auth','traveler.verified'])->group(function(){
    Route::get('/guide/dashboard',[\App\Http\Controllers\GuideController::class,'dashboard'])->name('guides.dashboard');
    Route::post('/guide/apply',[\App\Http\Controllers\GuideController::class,'apply'])->middleware('throttle:5,1')->name('guides.apply');
    Route::post('/guides/{guide}/request',[\App\Http\Controllers\GuideBookingController::class,'requestBooking'])->middleware('throttle:5,1')->name('guides.request');
    Route::get('/my/guides',[\App\Http\Controllers\GuideBookingController::class,'mine'])->name('guides.mine');
    Route::get('/my/guides/{booking}',[\App\Http\Controllers\GuideBookingController::class,'show'])->name('guides.booking');
    Route::get('/guide-payment/success',[\App\Http\Controllers\GuideBookingController::class,'success'])->name('guides.success');
    Route::post('/my/guides/{booking}/pay',[\App\Http\Controllers\GuideBookingController::class,'resume'])->middleware('throttle:5,1')->name('guides.resume');
    Route::post('/my/guides/{booking}/refresh',[\App\Http\Controllers\GuideBookingController::class,'refresh'])->middleware('throttle:10,1')->name('guides.refresh');
    Route::post('/my/guides/{booking}/abandon',[\App\Http\Controllers\GuideBookingController::class,'abandon'])->middleware('throttle:5,1')->name('guides.abandon');
    Route::post('/my/guides/{booking}/withdraw',[\App\Http\Controllers\GuideBookingController::class,'withdraw'])->middleware('throttle:5,1')->name('guides.withdraw');
    Route::post('/my/guides/{booking}/cancel',[\App\Http\Controllers\GuideBookingController::class,'cancel'])->middleware('throttle:5,1')->name('guides.cancel');
    Route::post('/my/guides/{booking}/review',[\App\Http\Controllers\GuideController::class,'review'])->middleware('throttle:5,1')->name('guides.review');
    Route::post('/guides/{guide}/favorite',[\App\Http\Controllers\GuideController::class,'favorite'])->name('guides.favorite');
    Route::get('/my/guide-favorites',[\App\Http\Controllers\GuideController::class,'favorites'])->name('guides.favorites');
});
Route::post('/guide/requests/{booking}/decision',[\App\Http\Controllers\GuideBookingController::class,'decision'])->middleware(['auth','throttle:20,1'])->name('guides.decision');
Route::middleware(['auth','admin'])->prefix('guide-verification')->group(function(){
    Route::get('/',[\App\Http\Controllers\GuideController::class,'admin'])->name('guides.admin');
    Route::get('/{guide}/license',[\App\Http\Controllers\GuideController::class,'license'])->name('guides.license');
    Route::post('/{guide}/approve',[\App\Http\Controllers\GuideController::class,'approve'])->name('guides.approve');
});

Route::get('/plan/local-flights',[\App\Http\Controllers\LocalFlightController::class,'index'])->name('local-flights.index');
Route::middleware(['auth','traveler.verified'])->group(function(){
    Route::get('/owner/dashboard',[\App\Http\Controllers\OwnerDashboardController::class,'index'])->name('owner.dashboard');
    Route::get('/owner/report',[\App\Http\Controllers\OwnerDashboardController::class,'report'])->name('owner.report');
    Route::post('/owner/bookings/{booking}/complete',[\App\Http\Controllers\OwnerDashboardController::class,'complete'])->name('owner.booking.complete');
    Route::post('/owner/reviews/{review}/reply',[\App\Http\Controllers\OwnerDashboardController::class,'reply'])->name('owner.review.reply');
    Route::post('/owner/companies',[\App\Http\Controllers\OwnerDashboardController::class,'company'])->name('owner.company.store');
    Route::put('/owner/companies/{company}',[\App\Http\Controllers\OwnerDashboardController::class,'company'])->name('owner.company.update');
    Route::post('/owner/restaurants',[\App\Http\Controllers\OwnerDashboardController::class,'restaurant'])->name('owner.restaurant.store');
    Route::put('/owner/restaurants/{restaurant}',[\App\Http\Controllers\OwnerDashboardController::class,'restaurant'])->name('owner.restaurant.update');
    Route::post('/owner/flights',[\App\Http\Controllers\OwnerDashboardController::class,'flight'])->name('owner.flight.store');
    Route::put('/owner/flights/{flight}',[\App\Http\Controllers\OwnerDashboardController::class,'flight'])->name('owner.flight.update');
    Route::get('/notifications',[\App\Http\Controllers\PartnerNotificationController::class,'index'])->name('visit.notifications');
    Route::post('/notifications/preferences',[\App\Http\Controllers\PartnerNotificationController::class,'preferences'])->name('visit.notifications.preferences');
    Route::post('/notifications/read',[\App\Http\Controllers\PartnerNotificationController::class,'read'])->name('visit.notifications.read');
    Route::post('/local-flights/{flight}/checkout',[\App\Http\Controllers\LocalFlightController::class,'checkout'])->middleware('throttle:5,1')->name('local-flights.checkout');
    Route::get('/local-flight-payment/success',[\App\Http\Controllers\LocalFlightController::class,'success'])->name('local-flights.success');
    Route::get('/my/local-flights',[\App\Http\Controllers\LocalFlightController::class,'mine'])->name('local-flights.mine');
    Route::get('/my/local-flights/{booking}',[\App\Http\Controllers\LocalFlightController::class,'show'])->name('local-flights.booking');
    Route::post('/my/local-flights/{booking}/resume',[\App\Http\Controllers\LocalFlightController::class,'resume'])->middleware('throttle:5,1')->name('local-flights.resume');
    Route::post('/my/local-flights/{booking}/refresh',[\App\Http\Controllers\LocalFlightController::class,'refresh'])->middleware('throttle:10,1')->name('local-flights.refresh');
    Route::post('/my/local-flights/{booking}/cancel',[\App\Http\Controllers\LocalFlightController::class,'cancel'])->middleware('throttle:5,1')->name('local-flights.cancel');
    Route::post('/my/local-flights/{booking}/review',[\App\Http\Controllers\LocalFlightController::class,'review'])->middleware('throttle:5,1')->name('local-flights.review');
    Route::post('/my/local-flights/{booking}/abandon',[\App\Http\Controllers\LocalFlightController::class,'abandon'])->middleware('throttle:5,1')->name('local-flights.abandon');
});


Route::post('/language',[\App\Http\Controllers\LocalizationController::class,'language'])->name('visit.language');
Route::middleware('auth')->group(function(){
    Route::get('/translations',[\App\Http\Controllers\LocalizationController::class,'index'])->name('translations.index');
    Route::put('/translations/{kind}/{id}',[\App\Http\Controllers\LocalizationController::class,'update'])->whereNumber('id')->middleware('throttle:30,1')->name('translations.update');
});
Route::middleware(['auth','traveler.verified'])->group(function(){
    Route::get('/my/bookings',[\App\Http\Controllers\UnifiedBookingController::class,'index'])->name('bookings.index');
    Route::get('/my/bookings/{booking}',[\App\Http\Controllers\UnifiedBookingController::class,'show'])->name('bookings.show');
    Route::post('/my/bookings/{booking}/review',[\App\Http\Controllers\UnifiedBookingController::class,'review'])->middleware('throttle:5,1')->name('bookings.review');
    Route::get('/my/bookings/{booking}/invoice',[\App\Http\Controllers\UnifiedBookingController::class,'invoice'])->name('bookings.invoice');
    Route::post('/my/bookings/{booking}/cancel',[\App\Http\Controllers\UnifiedBookingController::class,'cancel'])->middleware('throttle:5,1')->name('bookings.cancel');
    Route::post('/my/bookings/{booking}/flight-refresh',[\App\Http\Controllers\FlightCheckoutController::class,'refreshBooking'])->middleware('throttle:10,1')->name('bookings.flight.refresh');
    Route::post('/my/bookings/{booking}/flight-abandon',[\App\Http\Controllers\FlightCheckoutController::class,'abandonBooking'])->middleware('throttle:5,1')->name('bookings.flight.abandon');
    Route::get('/my/favorites',[\App\Http\Controllers\UnifiedBookingController::class,'favorites'])->name('favorites.index');
    Route::post('/favorites/{kind}/{id}',[\App\Http\Controllers\UnifiedBookingController::class,'favorite'])->whereNumber('id')->name('favorites.toggle');
    Route::delete('/my/favorites/{favorite}',[\App\Http\Controllers\UnifiedBookingController::class,'removeFavorite'])->name('favorites.remove');
});
