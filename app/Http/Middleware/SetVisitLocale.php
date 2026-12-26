<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetVisitLocale
{
    public function handle(Request $r, Closure $next)
    {
        $locale = $r->user()?->preferred_language ?? $r->session()->get('visit_locale', 'en');
        app()->setLocale(in_array($locale, ['en', 'ar', 'fr'], true) ? $locale : 'en');

        return $next($r);
    }
}
