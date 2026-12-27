<?php

namespace App\Support;

class PageImages
{
    public static function navigation(): array
    {
        $governorates = 'visit-jordan/pages/about/aboutImage/governoratesImage/';
        $about = 'visit-jordan/pages/about/aboutImage/';
        $plan = 'visit-jordan/pages/plan/planImage/';

        return [
            '/about' => 'images/royal.webp',
            '/about/geography' => $governorates.'rum.png',
            '/about/history' => $about.'historyImage/historyJerash.jpg',
            '/about/governorates' => $governorates.'romani.png',
            '/about/traditions' => $about.'cultureImage/socialTraditions.png',
            '/about/cuisine' => $about.'kitchenImage/mansaf.png',
            '/plan/getting-here' => $plan.'gettingHere/aliaAirPort.png',
            '/plan/getting-around' => $plan.'gettingAround/airportTaxi.png',
            '/plan/hotels' => 'images/royal.webp',
            '/plan/tour-guides' => $plan.'guides/Guide.png',
            '/plan/tourism-companies' => 'images/downtown.webp',
            '/plan/tourism-programs' => $governorates.'rum.png',
            '/things-to-do/art-culture' => $about.'aboutJordanImage/art.png',
            '/things-to-do/beaches' => 'images/aqba.webp',
            '/things-to-do/family' => $governorates.'ammanNationalPark.png',
            '/things-to-do/restaurants' => $about.'kitchenImage/mansaf.png',
            '/things-to-do/historical-sites' => $governorates.'jerashRuins.png',
            '/things-to-do/shopping' => $governorates.'saltMarket.png',
            '/things-to-do/sports' => $governorates.'redSeaDiving.png',
        ];
    }

    public static function current(): string
    {
        $path = '/'.trim(request()->path(), '/');
        $images = self::navigation();
        $fallback = match (true) {
            str_contains($path, 'hotel') => $images['/plan/hotels'],
            str_contains($path, 'guide') => $images['/plan/tour-guides'],
            str_contains($path, 'flight') => $images['/plan/getting-here'],
            str_contains($path, 'program') => $images['/plan/tourism-programs'],
            str_contains($path, 'restaurant') => $images['/things-to-do/restaurants'],
            default => 'images/petra.webp',
        };

        return SiteImage::url($images[$path] ?? $fallback);
    }
}
