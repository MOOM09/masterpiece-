<?php

use App\Http\Controllers\Admin\SiteImageController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'))->name('admin.home');
    Route::get('/site-images', [SiteImageController::class, 'index'])->name('admin.site-images.index');
    Route::post('/site-images/{id}', [SiteImageController::class, 'update'])->whereNumber('id')->name('admin.site-images.update');
    Route::get('/owner-applications', [\App\Http\Controllers\OwnerEstablishmentController::class, 'index'])->name('admin.owner-applications');
    Route::post('/owner-applications/{application}', [\App\Http\Controllers\OwnerEstablishmentController::class, 'review'])->name('admin.owner-applications.review');
    Route::get('/{section}', function (string $section) {
        $sections = json_decode(file_get_contents(public_path('admin/sections.json')), true);
        abort_unless(isset($sections[$section]), 404);

        return view('admin.section', ['section' => $section, 'label' => $sections[$section]['label']]);
    })->name('admin.section');
});
