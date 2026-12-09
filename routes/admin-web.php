<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'))->name('admin.home');
    Route::get('/{section}', function (string $section) {
        $sections = json_decode(file_get_contents(public_path('admin/sections.json')), true);
        abort_unless(isset($sections[$section]), 404);
        return view('admin.section', ['section' => $section, 'label' => $sections[$section]['label']]);
    })->name('admin.section');
});
