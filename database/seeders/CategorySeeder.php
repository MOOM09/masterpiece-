<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'place_categories' => [
                ['historical', 'Historical', 'تاريخية وأثرية', 'Historique'],
                ['natural', 'Natural', 'طبيعية', 'Nature'],
                ['religious', 'Religious', 'دينية', 'Religieux'],
                ['cultural', 'Cultural', 'ثقافية', 'Culturel'],
                ['adventure', 'Adventure', 'مغامرات', 'Aventure'],
                ['entertainment', 'Entertainment', 'ترفيهية', 'Divertissement'],
                ['shopping', 'Shopping', 'تسوق', 'Shopping'],
                ['wellness', 'Wellness', 'استجمام', 'Bien-être'],
            ],

            'event_categories' => [
                ['business', 'Business', 'أعمال', 'Affaires'],
                ['comedy', 'Comedy', 'كوميديا', 'Comédie'],
                ['culture', 'Culture', 'ثقافة', 'Culture'],
                ['festivals', 'Festivals', 'مهرجانات', 'Festivals'],
                ['media', 'Media', 'إعلام', 'Médias'],
                ['music', 'Music', 'موسيقى', 'Musique'],
                ['science', 'Science', 'علوم', 'Science'],
                ['sports', 'Sports', 'رياضة', 'Sports'],
                ['technology', 'Technology', 'تكنولوجيا', 'Technologie'],
            ],
        ];

        foreach ($categories as $table => $items) {
            foreach ($items as [$slug, $en, $ar, $fr]) {
                DB::table($table)->insertOrIgnore([
                    'slug' => $slug,
                    'name' => json_encode([
                        'en' => $en,
                        'ar' => $ar,
                        'fr' => $fr,
                    ], JSON_UNESCAPED_UNICODE),
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
