<?php

namespace App\Providers;

use App\Support\TranslationFields;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Independent buckets: opening history must not consume generation quota.
        foreach (['ai-send' => 5, 'ai-history' => 60, 'ai-clear' => 10, 'ai-statistics' => 15, 'admin-api' => 120] as $name => $limit) {
            RateLimiter::for($name, fn (Request $request) => Limit::perMinute($limit)
                ->by($request->user() ? 'user:'.$request->user()->id : 'ip:'.$request->ip()));
        }
        RateLimiter::for('web-login', fn (Request $request) => Limit::perMinute(25)->by($request->ip()));
        RateLimiter::for('admin-login', fn (Request $request) => Limit::perMinute(20)->by($request->ip()));

        foreach (TranslationFields::MODELS as [$class,$fields]) {
            $class::saving(fn ($model) => TranslationFields::capture($model));
        }
    }
}
