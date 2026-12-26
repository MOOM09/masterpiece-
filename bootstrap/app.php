<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\SetVisitLocale;
use App\Http\Middleware\TravelerVerified;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->statefulApi();
        $middleware->web(append: [SetVisitLocale::class]);
        $middleware->redirectGuestsTo(fn ($request) => $request->is('admin', 'admin/*', 'dashboard') ? route('admin.login') : route('login'));
        $middleware->redirectUsersTo(fn ($request) => $request->user()?->isAdmin() ? route('dashboard') : route('home'));

        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'traveler.verified' => TravelerVerified::class,
        ]);

    })

    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
