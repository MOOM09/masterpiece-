<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\SecurityHeaders;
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

        $middleware->append(SecurityHeaders::class);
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
        $exceptions->respond(function (\Symfony\Component\HttpFoundation\Response $response) {
            $request = request();
            $status = $response->getStatusCode();

            if ($request->expectsJson() || $request->is('api/*') || $status < 400 || $status >= 600) {
                return $response;
            }

            $locale = app()->getLocale();
            if ($request->hasSession()) {
                $locale = $request->session()->get('visit_locale', $locale);
            }
            $locale = in_array($locale, ['ar', 'en', 'fr'], true) ? $locale : 'en';
            $hotelOffer = $status === 410 && $request->is('hotels/offers/*');

            $headers = $response->headers->all();
            unset($headers['content-type'], $headers['content-length'], $headers['content-encoding']);

            return response()->view('errors.visit-jordan', compact('status', 'locale', 'hotelOffer'), $status, $headers)
                ->header('Cache-Control', 'no-store, private');
        });
    })->create();
