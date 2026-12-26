<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SiteImage
{
    public static function url(string $key): string
    {
        // Request-local cache; preserve the original URL before migration.
        $request = request();
        if (! $request->attributes->has('visit-jordan.site-images')) {
            $request->attributes->set('visit-jordan.site-images', Schema::hasTable('site_images')
                ? DB::table('site_images')->pluck('path', 'key')->all() : []);
        }
        $path = $request->attributes->get('visit-jordan.site-images')[$key] ?? $key;
        if (! is_string($path) || str_contains($path, '..') || ! preg_match('~^(visit-jordan|images|storage|admin)/[A-Za-z0-9_ ./%-]+$~', $path)) {
            $path = $key;
        }
        // Optional CDN origin must mirror the public directory structure.
        $base = config('site-images.cdn_url');
        if (is_string($base) && filter_var($base, FILTER_VALIDATE_URL)
            && str_starts_with($base, 'https://') && ! str_starts_with($path, 'storage/')) {
            return rtrim($base, '/').'/'.implode('/', array_map('rawurlencode', explode('/', $path)));
        }

        return asset($path);
    }
}
