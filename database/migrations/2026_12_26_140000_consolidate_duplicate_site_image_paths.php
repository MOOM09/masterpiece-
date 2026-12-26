<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach ($this->paths() as $original => $canonical) {
            DB::table('site_images')->where('key', $original)->where('path', $original)->update(['path' => $canonical]);
        }
    }

    public function down(): void
    {
        foreach ($this->paths() as $original => $canonical) {
            DB::table('site_images')->where('key', $original)->where('path', $canonical)->update(['path' => $original]);
        }
    }

    private function paths(): array
    {
        return [
            'images/Amman Design1.png' => 'images/downtown.png',
            'images/Amman Design1.webp' => 'images/downtown.webp',
            'visit-jordan/landingPageImage/Ayla.png' => 'images/Ayla.png',
            'visit-jordan/landingPageImage/JFEX.png' => 'images/JFEX.png',
            'visit-jordan/pages/plan/planImage/guides/aqba.png' => 'images/aqba.png',
            'visit-jordan/pages/plan/planImage/gettingHere/aqba.png' => 'images/aqba.png',
            'visit-jordan/pages/thingsToDo/thingsToDoImage/aqba.png' => 'images/aqba.png',
            'visit-jordan/pages/plan/planImage/gettingAround/aqba.png' => 'images/aqba.png',
            'visit-jordan/pages/about/aboutImage/cultureImage/aqba.png' => 'images/aqba.png',
            'visit-jordan/pages/about/aboutImage/historyImage/aqba.png' => 'images/aqba.png',
            'visit-jordan/pages/about/aboutImage/kitchenImage/aqba.png' => 'images/aqba.png',
            'visit-jordan/pages/jordanEvents/jordanEventsImage/aqba.png' => 'images/aqba.png',
            'visit-jordan/pages/about/aboutImage/geographyImage/aqba.png' => 'images/aqba.png',
            'visit-jordan/pages/about/aboutImage/aboutJordanImage/aqba.png' => 'images/aqba.png',
            'visit-jordan/pages/about/aboutImage/governoratesImage/aqba.png' => 'images/aqba.png',
            'visit-jordan/pages/currencyConverter/imageCurrencyConverter/aqba.png' => 'images/aqba.png',
            'visit-jordan/pages/plan/planImage/guides/dead.png' => 'images/dead.png',
            'visit-jordan/pages/plan/planImage/gettingHere/dead.png' => 'images/dead.png',
            'visit-jordan/pages/thingsToDo/thingsToDoImage/dead.png' => 'images/dead.png',
            'visit-jordan/pages/plan/planImage/gettingAround/dead.png' => 'images/dead.png',
            'visit-jordan/pages/about/aboutImage/cultureImage/dead.png' => 'images/dead.png',
            'visit-jordan/pages/about/aboutImage/historyImage/dead.png' => 'images/dead.png',
            'visit-jordan/pages/about/aboutImage/kitchenImage/dead.png' => 'images/dead.png',
            'visit-jordan/pages/jordanEvents/jordanEventsImage/dead.png' => 'images/dead.png',
            'visit-jordan/pages/about/aboutImage/geographyImage/dead.png' => 'images/dead.png',
            'visit-jordan/pages/about/aboutImage/aboutJordanImage/dead.png' => 'images/dead.png',
            'visit-jordan/pages/about/aboutImage/governoratesImage/dead.png' => 'images/dead.png',
            'visit-jordan/pages/currencyConverter/imageCurrencyConverter/dead.png' => 'images/dead.png',
            'visit-jordan/pages/plan/planImage/guides/petra.png' => 'images/petra.png',
            'visit-jordan/pages/plan/planImage/gettingHere/petra.png' => 'images/petra.png',
            'visit-jordan/pages/thingsToDo/thingsToDoImage/petra.png' => 'images/petra.png',
            'visit-jordan/pages/plan/planImage/gettingAround/petra.png' => 'images/petra.png',
            'visit-jordan/pages/about/aboutImage/cultureImage/petra.png' => 'images/petra.png',
            'visit-jordan/pages/about/aboutImage/historyImage/petra.png' => 'images/petra.png',
            'visit-jordan/pages/about/aboutImage/kitchenImage/petra.png' => 'images/petra.png',
            'visit-jordan/pages/jordanEvents/jordanEventsImage/petra.png' => 'images/petra.png',
            'visit-jordan/pages/about/aboutImage/geographyImage/petra.png' => 'images/petra.png',
            'visit-jordan/pages/about/aboutImage/aboutJordanImage/petra.png' => 'images/petra.png',
            'visit-jordan/pages/about/aboutImage/governoratesImage/petra.png' => 'images/petra.png',
            'visit-jordan/pages/currencyConverter/imageCurrencyConverter/petra.png' => 'images/petra.png',
            'visit-jordan/pages/plan/planImage/guides/royal.png' => 'images/royal.png',
            'visit-jordan/pages/plan/planImage/gettingHere/royal.png' => 'images/royal.png',
            'visit-jordan/pages/thingsToDo/thingsToDoImage/royal.png' => 'images/royal.png',
            'visit-jordan/pages/plan/planImage/gettingAround/royal.png' => 'images/royal.png',
            'visit-jordan/pages/about/aboutImage/cultureImage/royal.png' => 'images/royal.png',
            'visit-jordan/pages/about/aboutImage/historyImage/royal.png' => 'images/royal.png',
            'visit-jordan/pages/about/aboutImage/kitchenImage/royal.png' => 'images/royal.png',
            'visit-jordan/pages/jordanEvents/jordanEventsImage/royal.png' => 'images/royal.png',
            'visit-jordan/pages/about/aboutImage/geographyImage/royal.png' => 'images/royal.png',
            'visit-jordan/pages/about/aboutImage/aboutJordanImage/royal.png' => 'images/royal.png',
            'visit-jordan/pages/about/aboutImage/governoratesImage/royal.png' => 'images/royal.png',
            'visit-jordan/pages/currencyConverter/imageCurrencyConverter/royal.png' => 'images/royal.png',
            'visit-jordan/pages/plan/planImage/gettingAround/bole.png' => 'visit-jordan/landingPageImage/bole.png',
            'visit-jordan/pages/about/aboutImage/cultureImage/bole.png' => 'visit-jordan/landingPageImage/bole.png',
            'visit-jordan/pages/about/aboutImage/historyImage/bole.png' => 'visit-jordan/landingPageImage/bole.png',
            'visit-jordan/pages/about/aboutImage/kitchenImage/bole.png' => 'visit-jordan/landingPageImage/bole.png',
            'visit-jordan/pages/about/aboutImage/geographyImage/bole.png' => 'visit-jordan/landingPageImage/bole.png',
            'visit-jordan/pages/about/aboutImage/aboutJordanImage/bole.png' => 'visit-jordan/landingPageImage/bole.png',
            'visit-jordan/pages/about/aboutImage/governoratesImage/bole.png' => 'visit-jordan/landingPageImage/bole.png',
            'visit-jordan/pages/plan/planImage/defaultProfile.png' => 'visit-jordan/pages/jordanEvents/defaultProfile.png',
            'visit-jordan/pages/about/aboutImage/defaultProfile.png' => 'visit-jordan/pages/jordanEvents/defaultProfile.png',
            'visit-jordan/pages/currencyConverter/defaultProfile.png' => 'visit-jordan/pages/jordanEvents/defaultProfile.png',
            'visit-jordan/pages/about/aboutImage/governoratesImage/baptismSite.png' => 'visit-jordan/pages/about/aboutImage/historyImage/baptismSite.png',
        ];
    }
};
