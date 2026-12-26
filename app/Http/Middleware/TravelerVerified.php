<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TravelerVerified
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user()?->is_active && ! $request->user()->isAdmin() && $request->user()->isFullyVerified(), 403);

        return $next($request);
    }
}
