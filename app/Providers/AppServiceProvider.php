<?php

namespace App\Providers;

use App\Support\TranslationFields;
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
        foreach (TranslationFields::MODELS as [$class,$fields]) {
            $class::saving(fn ($model) => TranslationFields::capture($model));
        }
    }
}
