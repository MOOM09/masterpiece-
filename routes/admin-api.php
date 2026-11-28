<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Admin\{
    DashboardController,
    UserController,
    OwnerController,
    GovernorateController,
    PlaceController,
    PlaceCategoryController,
    EventController,
    EventCategoryController,
    FoodController,
    TraditionController,
    CompanyController,
    HotelController,
    RestaurantController,
    TourGuideController,
    TourismProgramController,
    ProgramActivityController,
    BookingController,
    PaymentController,
    ReviewController
};

Route::middleware(['auth:sanctum', 'admin'])
    ->prefix('admin')
    ->name('api.admin.')
    ->group(function () {

       Route::get('dashboard', [
    DashboardController::class, 'index'
])->name('dashboard');

        Route::apiResources([
            'governorates' => GovernorateController::class,
            'places' => PlaceController::class,
            'place-categories' => PlaceCategoryController::class,
            'events' => EventController::class,
            'event-categories' => EventCategoryController::class,
            'foods' => FoodController::class,
            'traditions' => TraditionController::class,
            'companies' => CompanyController::class,
            'hotels' => HotelController::class,
            'restaurants' => RestaurantController::class,
            'tour-guides' => TourGuideController::class,
            'tourism-programs' => TourismProgramController::class,
            'program-activities' => ProgramActivityController::class,
        ]);

        $readOnly = [
            'users' => UserController::class,
            'owners' => OwnerController::class,
            'bookings' => BookingController::class,
            'payments' => PaymentController::class,
            'reviews' => ReviewController::class,
        ];

        foreach ($readOnly as $uri => $controller) {
            Route::apiResource($uri, $controller)
                ->only(['index', 'show']);
        }

        Route::patch('users/{id}/status', [
    UserController::class, 'status'
])->name('users.status');

Route::patch('bookings/{id}/status', [
    BookingController::class, 'status'
])->name('bookings.status');

Route::patch('reviews/{id}/status', [
    ReviewController::class, 'status'
])->name('reviews.status');

        $approvals = [
            'owners' => OwnerController::class,
            'companies' => CompanyController::class,
            'hotels' => HotelController::class,
            'restaurants' => RestaurantController::class,
            'tour-guides' => TourGuideController::class,
            'tourism-programs' => TourismProgramController::class,
        ];

       foreach ($approvals as $uri => $controller) {
    Route::patch($uri . '/{id}/approval', [
        $controller, 'approval'
    ])->name($uri . '.approval');
}
    });