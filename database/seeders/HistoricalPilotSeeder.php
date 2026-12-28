<?php

namespace Database\Seeders;

use App\Models\Governorate;
use App\Models\Place;
use App\Models\PlaceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HistoricalPilotSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $category = PlaceCategory::firstOrCreate(['slug' => 'historical'], ['name' => ['en' => 'Historical Sites', 'ar' => 'المواقع الأثرية', 'fr' => 'Sites historiques'], 'is_active' => true]);
            $sites = [
                ['petra', 'maan', ['en' => 'Petra', 'ar' => 'البتراء', 'fr' => 'Pétra'], ['en' => 'Petra was a major Nabataean city and trading centre, renowned for monuments carved into sandstone. The Siq leads to the Treasury. Petra became a UNESCO World Heritage Site in 1985.', 'ar' => 'كانت البتراء مدينة نبطية ومركزاً تجارياً مهماً، وتشتهر بمعالمها المنحوتة في الحجر الرملي. يؤدي السيق إلى الخزنة. أدرجت البتراء على قائمة التراث العالمي عام 1985.', 'fr' => 'Pétra était une grande cité nabatéenne et un centre commercial, célèbre pour ses monuments taillés dans le grès. Le Siq mène au Trésor. Pétra est inscrite au patrimoine mondial depuis 1985.'], 'images/petra.webp', 'https://www.google.com/maps/search/?api=1&query=Petra%20Jordan'],
                ['roman-theatre', 'amman', ['en' => 'Roman Theatre', 'ar' => 'المدرج الروماني', 'fr' => 'Théâtre romain'], ['en' => 'The Roman Theatre in downtown Amman dates to the second century CE, when the city was known as Philadelphia. Its tiered seating is built into a hillside and faces the former Roman civic centre.', 'ar' => 'يعود المدرج الروماني في وسط عمّان إلى القرن الثاني الميلادي، حين كانت المدينة تعرف باسم فيلادلفيا. بنيت مدرجاته على سفح تل مقابل المركز المدني الروماني القديم.', 'fr' => 'Le théâtre romain du centre d’Amman date du IIe siècle, lorsque la ville portait le nom de Philadelphie. Ses gradins sont aménagés sur un versant face à l’ancien centre civique romain.'], 'images/historical-placeholder.svg', 'https://www.google.com/maps/search/?api=1&query=Roman%20Theatre%20Amman'],
            ];
            foreach ($sites as [$slug, $region, $name, $description, $image, $map]) {
                $governorate = Governorate::where('slug', $region)->firstOrFail();
                $place = Place::where('governorate_id', $governorate->id)->where(fn ($q) => $q->where('slug', $slug)->orWhere('name->en', $name['en'])->orWhere('name->ar', $name['ar']))->first();
                if (! $place) {
                    $place = Place::create(['slug' => $slug, 'governorate_id' => $governorate->id, 'name' => $name, 'description' => $description, 'images' => [$image], 'google_maps_url' => $map, 'is_active' => true]);
                } else {
                    $place->name = array_replace($name, array_filter($place->name ?? []));
                    $place->description = array_replace($description, array_filter($place->description ?? []));
                    $place->google_maps_url = $place->google_maps_url ?: $map;
                    $place->save();
                }
                $place->categories()->syncWithoutDetaching([$category->id]);
            }
        });
    }
}
