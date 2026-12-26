<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_images', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('path');
        });
        $paths = [
            'visit-jordan/pages/about/aboutImage/aboutJordanImage/art.png',
            'visit-jordan/pages/about/aboutImage/aboutJordanImage/bole.png',
            'visit-jordan/pages/about/aboutImage/aboutJordanImage/coffe.png',
            'visit-jordan/pages/about/aboutImage/aboutJordanImage/masnsaf.png',
            'visit-jordan/pages/about/aboutImage/aboutJordanImage/nature1.png',
            'visit-jordan/pages/about/aboutImage/aboutJordanImage/nature2.png',
            'visit-jordan/pages/about/aboutImage/aboutJordanImage/royal.png',
            'visit-jordan/pages/about/aboutImage/cultureImage/eidTraditions.png',
            'visit-jordan/pages/about/aboutImage/cultureImage/heroFsefsa.png',
            'visit-jordan/pages/about/aboutImage/cultureImage/jordanianDabke.png',
            'visit-jordan/pages/about/aboutImage/cultureImage/jordanianDress.png',
            'visit-jordan/pages/about/aboutImage/cultureImage/nationalCelebrations.png',
            'visit-jordan/pages/about/aboutImage/cultureImage/petra.png',
            'visit-jordan/pages/about/aboutImage/cultureImage/ramadanIftar.png',
            'visit-jordan/pages/about/aboutImage/cultureImage/socialTraditions.png',
            'visit-jordan/pages/about/aboutImage/cultureImage/traditionalCrafts.png',
            'visit-jordan/pages/about/aboutImage/geographyImage/dead.png',
            'visit-jordan/pages/about/aboutImage/geographyImage/geo1.png',
            'visit-jordan/pages/about/aboutImage/geographyImage/geo10.jpg',
            'visit-jordan/pages/about/aboutImage/geographyImage/geo11.jpg',
            'visit-jordan/pages/about/aboutImage/geographyImage/geo12.jpg',
            'visit-jordan/pages/about/aboutImage/geographyImage/geo13.png',
            'visit-jordan/pages/about/aboutImage/geographyImage/geo14.png',
            'visit-jordan/pages/about/aboutImage/geographyImage/geo15.jpg',
            'visit-jordan/pages/about/aboutImage/geographyImage/geo16.png',
            'visit-jordan/pages/about/aboutImage/geographyImage/geo17.png',
            'visit-jordan/pages/about/aboutImage/geographyImage/geo2.png',
            'visit-jordan/pages/about/aboutImage/geographyImage/geo3.png',
            'visit-jordan/pages/about/aboutImage/geographyImage/geo4.png',
            'visit-jordan/pages/about/aboutImage/geographyImage/geo5.png',
            'visit-jordan/pages/about/aboutImage/geographyImage/geo6.jpg',
            'visit-jordan/pages/about/aboutImage/geographyImage/geo7.jpg',
            'visit-jordan/pages/about/aboutImage/geographyImage/geo8.jpg',
            'visit-jordan/pages/about/aboutImage/geographyImage/geo9.jpg',
            'visit-jordan/pages/about/aboutImage/governoratesImage/romani.png',
            'visit-jordan/pages/about/aboutImage/historyImage/abdallah2.jpg',
            'visit-jordan/pages/about/aboutImage/historyImage/abdallahone.jpg',
            'visit-jordan/pages/about/aboutImage/historyImage/historyFlag.jpg',
            'visit-jordan/pages/about/aboutImage/historyImage/husen.jpg',
            'visit-jordan/pages/about/aboutImage/historyImage/shreef.png',
            'visit-jordan/pages/about/aboutImage/historyImage/talal.jpg',
            'visit-jordan/pages/about/aboutImage/kitchenImage/kunafa.png',
            'visit-jordan/pages/about/aboutImage/kitchenImage/mansaf.png',
            'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneDinar2022.png',
            'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiftyDinars2023.png',
            'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneDinar2022.png',
            'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTwentyDinars2023.png',
            'visit-jordan/pages/plan/planImage/gettingAround/GoJo.png',
            'visit-jordan/pages/plan/planImage/gettingAround/airportTaxi.png',
            'visit-jordan/pages/plan/planImage/gettingAround/busAmman.png',
            'visit-jordan/pages/plan/planImage/gettingAround/cab.png',
            'visit-jordan/pages/plan/planImage/gettingAround/coaster.png',
            'visit-jordan/pages/plan/planImage/gettingAround/jeny.png',
            'visit-jordan/pages/plan/planImage/gettingAround/kareem.png',
            'visit-jordan/pages/plan/planImage/gettingAround/petra.png',
            'visit-jordan/pages/plan/planImage/gettingAround/petraRide.png',
            'visit-jordan/pages/plan/planImage/gettingAround/speedBus.png',
            'visit-jordan/pages/plan/planImage/gettingAround/srvice.png',
            'visit-jordan/pages/plan/planImage/gettingAround/taxi.png',
            'visit-jordan/pages/plan/planImage/gettingAround/taxiF.png',
            'visit-jordan/pages/plan/planImage/gettingAround/uber.png',
            'visit-jordan/pages/plan/planImage/gettingHere/aliaairport2.png',
            'visit-jordan/pages/plan/planImage/gettingHere/hussienairport.png',
            'visit-jordan/pages/plan/planImage/gettingHere/markaairport.png',
        ];
        foreach (array_chunk($paths, 100) as $chunk) {
            DB::table('site_images')->insert(array_map(fn ($path) => ['key' => $path, 'path' => $path], $chunk));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('site_images');
    }
};
