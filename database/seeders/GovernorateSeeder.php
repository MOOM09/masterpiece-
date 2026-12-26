<?php

namespace Database\Seeders;

use App\Models\Governorate;
use Illuminate\Database\Seeder;

class GovernorateSeeder extends Seeder
{
    public function run(): void
    {
        $governorates = [
            [
                'slug' => 'amman',
                'name' => [
                    'en' => 'Amman',
                    'ar' => 'عمّان',
                    'fr' => 'Amman',
                ],
            ],
            [
                'slug' => 'irbid',
                'name' => [
                    'en' => 'Irbid',
                    'ar' => 'إربد',
                    'fr' => 'Irbid',
                ],
            ],
            [
                'slug' => 'zarqa',
                'name' => [
                    'en' => 'Zarqa',
                    'ar' => 'الزرقاء',
                    'fr' => 'Zarqa',
                ],
            ],
            [
                'slug' => 'balqa',
                'name' => [
                    'en' => 'Balqa',
                    'ar' => 'البلقاء',
                    'fr' => 'Balqa',
                ],
            ],
            [
                'slug' => 'madaba',
                'name' => [
                    'en' => 'Madaba',
                    'ar' => 'مادبا',
                    'fr' => 'Madaba',
                ],
            ],
            [
                'slug' => 'mafraq',
                'name' => [
                    'en' => 'Mafraq',
                    'ar' => 'المفرق',
                    'fr' => 'Mafraq',
                ],
            ],
            [
                'slug' => 'jerash',
                'name' => [
                    'en' => 'Jerash',
                    'ar' => 'جرش',
                    'fr' => 'Jerash',
                ],
            ],
            [
                'slug' => 'ajloun',
                'name' => [
                    'en' => 'Ajloun',
                    'ar' => 'عجلون',
                    'fr' => 'Ajloun',
                ],
            ],
            [
                'slug' => 'karak',
                'name' => [
                    'en' => 'Karak',
                    'ar' => 'الكرك',
                    'fr' => 'Karak',
                ],
            ],
            [
                'slug' => 'tafilah',
                'name' => [
                    'en' => 'Tafilah',
                    'ar' => 'الطفيلة',
                    'fr' => 'Tafilah',
                ],
            ],
            [
                'slug' => 'maan',
                'name' => [
                    'en' => "Ma'an",
                    'ar' => 'معان',
                    'fr' => "Ma'an",
                ],
            ],
            [
                'slug' => 'aqaba',
                'name' => [
                    'en' => 'Aqaba',
                    'ar' => 'العقبة',
                    'fr' => 'Aqaba',
                ],
            ],
        ];

        foreach ($governorates as $governorate) {
            Governorate::firstOrCreate(
                ['slug' => $governorate['slug']],
                $governorate
            );
        }
    }
}
