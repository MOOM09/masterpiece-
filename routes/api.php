<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FlightController;
use App\Http\Controllers\FlightCheckoutController;
use App\Http\Controllers\GuideBookingController;
use App\Http\Controllers\HotelBookingController;
use App\Http\Controllers\LocalFlightController;
use App\Http\Controllers\ProgramBookingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

Route::post('/flights/search', [FlightController::class, 'search'])->middleware('throttle:10,1');
Route::get('/flights/offers/{id}', [FlightController::class, 'show'])->where('id', 'off_[A-Za-z0-9]+')->middleware('throttle:30,1');

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

});

Route::middleware(['auth:sanctum', 'admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/me', function (Request $request) {
            return response()->json([
                'message' => 'Admin authenticated successfully',
                'user' => $request->user(),
            ]);
        });

    });

require __DIR__.'/admin-api.php';
Route::post('/stripe/flight-webhook', [FlightCheckoutController::class, 'webhook']);

Route::post('/stripe/hotel-webhook', [HotelBookingController::class, 'webhook']);

Route::post('/stripe/program-webhook', [ProgramBookingController::class, 'webhook']);

Route::post('/stripe/guide-webhook', [GuideBookingController::class, 'webhook']);

Route::post('/stripe/local-flight-webhook', [LocalFlightController::class, 'webhook']);

Route::post('/stripe/restaurant-webhook', [\App\Http\Controllers\RestaurantBookingController::class, 'webhook']);

Route::post('/stripe/webhook', \App\Http\Controllers\StripeWebhookController::class);
