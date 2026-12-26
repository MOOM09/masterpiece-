<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Food;
use App\Models\Governorate;
use App\Models\Place;
use App\Models\PlaceCategory;
use App\Models\Tradition;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OriginalContentSeeder extends Seeder
{
    // Explicit initial import only. Never called from DatabaseSeeder.
    // Existing content is not overwritten. Deleted content may be recreated on rerun.
    public function run(): void
    {
        $data = json_decode(file_get_contents(database_path('seeders/data/original-content.json')), true, 512, JSON_THROW_ON_ERROR);
        DB::transaction(function () use ($data) {
            foreach ($data['governorates'] as $row) {
                $gov = Governorate::firstOrCreate(['slug' => $row['slug']], $row);
                if (! $gov->description && $row['description']['en']) {
                    $gov->description = $row['description'];
                }
                if (! $gov->images && $row['images']) {
                    $gov->images = $row['images'];
                }
                if ($gov->isDirty()) {
                    $gov->save();
                }
            }
            PlaceCategory::firstOrCreate(['slug' => 'beach'], ['name' => ['en' => 'Beaches', 'ar' => 'الشواطئ', 'fr' => 'Plages'], 'is_active' => true]);
            foreach ($data['places'] as $row) {
                $gov = Governorate::where('slug', $row['governorate'])->first();
                if (! $gov) {
                    continue;
                }
                $categories = $row['categories'] ?? [];
                unset($row['governorate'], $row['categories']);
                $slug = Str::slug($row['name']['en']);
                if (! $slug || Place::where('slug', $slug)->exists() || Place::where('name->en', $row['name']['en'])->exists()) {
                    continue;
                }
                $place = Place::create($row + ['slug' => $slug, 'governorate_id' => $gov->id, 'is_active' => true]);
                $place->categories()->sync(PlaceCategory::whereIn('slug', $categories)->pluck('id'));
            }
            foreach (['foods' => Food::class, 'traditions' => Tradition::class] as $key => $model) {
                foreach ($data[$key] as $row) {
                    if (! $model::where('name->en', $row['name']['en'])->exists()) {
                        $model::create($row + ['is_active' => true]);
                    }
                }
            }
            foreach ($data['events'] as $row) {
                $start = $row['start_date'] ?? null;
                $end = $row['end_date'] ?? null;
                if (! $this->validDate($start)) {
                    $this->command?->warn('Skipping event without a valid start date: '.$row['name']['en']);

                    continue;
                }
                if ($end === '' || $end === null) {
                    $row['end_date'] = null;
                } elseif (! $this->validDate($end) || $end < $start) {
                    $this->command?->warn('Skipping event with an invalid end date: '.$row['name']['en']);

                    continue;
                }
                $gov = Governorate::where('slug', Str::slug($row['governorate']))->first();
                if (! $gov) {
                    continue;
                }
                $category = EventCategory::where('slug', Str::slug($row['category']))->first();
                unset($row['governorate'],$row['category']);
                $slug = Str::slug($row['name']['en']);
                if (! $slug || Event::where('slug', $slug)->exists() || Event::where('name->en', $row['name']['en'])->exists()) {
                    continue;
                }
                $event = Event::create($row + ['slug' => $slug, 'governorate_id' => $gov->id, 'is_free' => false, 'is_trending' => false]);
                if ($category) {
                    $event->categories()->attach($category->id);
                }
            }
            foreach ($data['companies'] as $row) {
                if (! Company::where('type', $row['type'])->where('name->en', $row['name']['en'])->exists()) {
                    $company = new Company($row + ['is_active' => false]);
                    $company->forceFill(['approval_status' => 'pending'])->save();
                }
            }
        });
        $this->call(GovernorateCarouselSeeder::class);
    }

    private function validDate(mixed $value): bool
    {
        if (! is_string($value) || ! preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $value, $parts)) {
            return false;
        }

        return (int) $parts[1] >= 1000 && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
    }
}
