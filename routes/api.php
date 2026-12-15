<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FlightController;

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
Route::post('/stripe/flight-webhook', [\App\Http\Controllers\FlightCheckoutController::class,'webhook']);

Route::post('/stripe/hotel-webhook',[\App\Http\Controllers\HotelBookingController::class,'webhook']);

Route::post('/stripe/program-webhook',[\App\Http\Controllers\ProgramBookingController::class,'webhook']);

Route::post('/stripe/guide-webhook',[\App\Http\Controllers\GuideBookingController::class,'webhook']);

Route::post('/stripe/local-flight-webhook',[\App\Http\Controllers\LocalFlightController::class,'webhook']);
