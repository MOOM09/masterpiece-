<?php

namespace Database\Seeders;

use App\Models\Governorate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GovernorateCarouselSeeder extends Seeder
{
    public function run(): void
    {
        $rows = json_decode(file_get_contents(database_path('seeders/data/governorate-carousel.json')), true, 512, JSON_THROW_ON_ERROR);
        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $governorate = Governorate::where('slug', $row['slug'])->first();
                if (! $governorate) {
                    continue;
                }
                unset($row['slug']);
                foreach ($row as $field => $value) {
                    if ($governorate->{$field} === null) {
                        $governorate->{$field} = $value;
                    }
                }
                if ($governorate->isDirty()) {
                    $governorate->save();
                }
            }
        });
    }
}
