<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const PATHS = [
        'images/petra.webp',
        'images/profile.svg',
        'visit-jordan/pages/about/aboutImage/cultureImage/arabicCoffee.png',
        'visit-jordan/pages/about/aboutImage/cultureImage/bedouinTent.png',
        'visit-jordan/pages/about/aboutImage/historyImage/historyBattleAqaba.jpg',
        'visit-jordan/pages/about/aboutImage/historyImage/historyBattleFahl.jpg',
        'visit-jordan/pages/about/aboutImage/historyImage/historyBattleKarameh.jpg',
        'visit-jordan/pages/about/aboutImage/historyImage/historyBattleMutah.jpg',
        'visit-jordan/pages/about/aboutImage/historyImage/historyBattleTafila.jpg',
        'visit-jordan/pages/about/aboutImage/historyImage/historyBattleYarmouk.jpg',
        'visit-jordan/pages/plan/planImage/gettingHere/royalAirline.png',
    ];

    public function up(): void
    {
        foreach (self::PATHS as $path) {
            DB::table('site_images')->insertOrIgnore(['key' => $path, 'path' => $path]);
        }
    }

    public function down(): void
    {
        // Preserve administrator changes and pre-existing records.
    }
};
