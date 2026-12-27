<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $headers = $response->headers;
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        if (! $headers->has('X-Frame-Options')) {
            $headers->set('X-Frame-Options', 'SAMEORIGIN');
        }
        // Same-origin camera/microphone remain possible for the future tourism guide.
        $headers->set('Permissions-Policy', 'camera=(self), microphone=(self), geolocation=(self)');
        if (app()->isProduction() && $request->isSecure()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        if ($request->is('ai-chat', 'ai-chat/*', 'owner/*', 'admin/*', 'my/*', 'api/admin/*')) {
            $headers->set('Cache-Control', 'private, no-store');
        }

        // AI workspaces contain no third-party scripts or inline executable code.
        // Leave other pages' existing CSP untouched until their legacy scripts are audited.
        if ($request->is('ai-chat', 'owner/ai-chat', 'admin/ai-chat') && $request->isMethod('GET') && $response->isSuccessful()) {
            $headers->set('Content-Security-Policy', "default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; font-src 'self'; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
            $headers->set('X-Frame-Options', 'DENY');
        }

        return $response;
    }
}
