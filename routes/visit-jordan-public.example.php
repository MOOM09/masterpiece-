<?php
// Snippet only. MERGE into routes/web.php (do not replace the existing admin routes).
// If your current app already defines '/', 'login', 'register' or 'logout', edit the EXISTING route/controller instead of defining duplicate names.
// Put this home route before a catch-all route.
use Illuminate\Support\Facades\Route;
Route::get('/', fn () => view('visit-jordan.home'))->name('home');

// Breeze already owns GET/POST login/register/logout. DO NOT duplicate its routes.
// To use the new UI, change the existing Breeze controllers to return:
// GET login    -> return view('visit-jordan.auth.login');
// GET register -> return view('visit-jordan.auth.register');
