<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'admin'])->name('dashboard');

require __DIR__.'/auth.php';
require __DIR__.'/admin-web.php';

Route::get('/profile', function () { return view('auth.traveler-profile'); })->middleware(['auth', 'traveler.verified'])->name('traveler.profile');
