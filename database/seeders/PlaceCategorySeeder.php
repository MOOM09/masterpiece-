<?php

namespace Database\Seeders;

use App\Models\PlaceCategory;
use Illuminate\Database\Seeder;

class PlaceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['historical', 'Historical', 'تاريخية وأثرية', 'Historique'],
            ['natural', 'Natural', 'طبيعية', 'Nature'],
            ['religious', 'Religious', 'دينية', 'Religieux'],
            ['cultural', 'Cultural', 'ثقافية', 'Culturel'],
            ['adventure', 'Adventure', 'مغامرات', 'Aventure'],
            ['entertainment', 'Entertainment', 'ترفيهية', 'Divertissement'],
            ['shopping', 'Shopping', 'تسوق', 'Shopping'],
            ['wellness', 'Wellness', 'استجمام', 'Bien-être'],
        ];

        foreach ($categories as [$slug, $en, $ar, $fr]) {
            PlaceCategory::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => [
                        'en' => $en,
                        'ar' => $ar,
                        'fr' => $fr,
                    ],
                ]
            );
        }
    }
}
