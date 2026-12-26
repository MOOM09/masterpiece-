<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\TourismProgram;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class TourismProgramDemoSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            'amman' => [
                ['Amman Heritage Walk', 1, 24, ['Citadel and Roman Theatre']],
                ['Downtown Food Discovery', 1, 30, ['Downtown markets and Jordanian food tasting']],
                ['Amman Museums Day', 1, 32, ['Jordan Museum and heritage exhibits']],
                ['Amman Art and Culture', 1, 28, ['Art galleries and Rainbow Street']],
                ['Amman Family Discovery', 1, 35, ['Family-friendly parks and cultural stops']],
                ['Amman Photography Day', 1, 26, ['City viewpoints and historic streets']],
                ['Amman Weekend Escape', 2, 95, ['Citadel and downtown', 'Museums and local markets']],
                ['Amman Culinary Weekend', 2, 110, ['Traditional food and markets', 'Cooking experience and city walk']],
                ['Amman History Explorer', 2, 90, ['Roman Theatre and Citadel', 'Jordan Museum and old neighborhoods']],
                ['Amman Culture Retreat', 3, 145, ['Historic Amman', 'Art and cultural venues', 'Markets and local cuisine']],
            ],
            'maan' => [
                ['Petra Classic Day', 1, 75, ['Siq and Treasury walking itinerary']],
                ['Little Petra Discovery', 1, 38, ['Little Petra heritage trails']],
                ['Wadi Rum Desert Day', 1, 55, ['Desert landscapes and scenic stops']],
                ['Petra Photography Day', 1, 72, ['Petra landmarks and photography viewpoints']],
                ['Petra Heritage Weekend', 2, 145, ['Siq and Treasury', 'Petra heritage trails']],
                ['Wadi Rum Overnight', 2, 105, ['Desert exploration', 'Sunrise and camp departure']],
                ['Petra and Little Petra', 2, 135, ['Petra historic city', 'Little Petra and surrounding trails']],
                ['Petra and Wadi Rum Escape', 3, 210, ['Petra walking tour', 'Wadi Rum landscapes', 'Desert sunrise']],
                ['Ma’an Desert Heritage', 2, 100, ['Local heritage stops', 'Desert landscapes']],
                ['Southern Adventure Circuit', 3, 230, ['Little Petra', 'Petra exploration', 'Wadi Rum excursion']],
            ],
            'aqaba' => [
                ['Aqaba City Highlights', 1, 26, ['Aqaba Castle and city center']],
                ['Red Sea Beach Day', 1, 35, ['Beach relaxation and coastal promenade']],
                ['Aqaba Marine Discovery', 1, 48, ['Marine reserve coastal visit']],
                ['Aqaba Food Trail', 1, 30, ['Local markets and seafood tasting']],
                ['Aqaba Family Day', 1, 40, ['Coastal activities and family leisure']],
                ['Red Sea Photography', 1, 29, ['Coastal viewpoints and historic streets']],
                ['Aqaba Weekend Break', 2, 115, ['Aqaba city and castle', 'Beach and coastal leisure']],
                ['Aqaba Marine Weekend', 2, 130, ['Marine reserve', 'Coastal activities']],
                ['Aqaba Culture and Coast', 2, 105, ['Heritage walk', 'Local food and seaside exploration']],
                ['Red Sea Leisure Retreat', 3, 175, ['City heritage', 'Beach day', 'Coastal markets and departure']],
            ],
        ];
        $images = [
            'amman' => 'visit-jordan/pages/about/aboutImage/governoratesImage/ammanCitadel.png',
            'maan' => 'visit-jordan/pages/about/aboutImage/governoratesImage/petra.png',
            'aqaba' => 'visit-jordan/pages/about/aboutImage/governoratesImage/aqabaCityCenter.png',
        ];
        foreach ($groups as $city => $programs) {
            DB::transaction(function () use ($city, $programs, $images) {
                $company = Company::where('type', 'tourism')->where('name->en', 'Visit Jordan Demo — '.$city)->first();
                if (! $company) {
                    $company = new Company(['name' => ['en' => 'Visit Jordan Demo — '.$city], 'type' => 'tourism',
                        'description' => ['en' => 'Fictional educational operator. No real reservations.'], 'is_active' => true]);
                    $company->forceFill(['approval_status' => 'approved'])->save();
                }
                foreach ($programs as $i => [$name,$days,$price,$activities]) {
                    $key = 'vj-demo-'.$city.'-'.($i + 1);
                    $p = TourismProgram::where('demo_key', $key)->first();
                    if (! $p) {
                        $p = new TourismProgram;
                        $inclusions = ['transport', 'activities'];
                        if ($days > 1) {
                            $inclusions[] = 'hotel';
                        }
                        if ($days > 1 || $i % 3 === 1) {
                            $inclusions[] = 'meals';
                        }
                        if ($i % 3 !== 2) {
                            $inclusions[] = 'guide';
                        }
                        $p->forceFill(['demo_key' => $key, 'company_id' => $company->id, 'name' => ['en' => $name],
                            'description' => ['en' => 'Illustrative '.$days.'-day itinerary for the Visit Jordan educational demo. Activities and prices are fictional offers.'],
                            'duration_days' => $days, 'price_per_person' => $price, 'capacity' => 12 + $i % 5,
                            'images' => [$images[$city]], 'destinations' => [$city], 'inclusions' => $inclusions,
                            'approval_status' => 'approved', 'is_active' => true])->save();
                        foreach ($activities as $day => $activity) {
                            $p->activities()->create([
                                'day_number' => $day + 1, 'activity_order' => 1, 'destination' => $city,
                                'name' => ['en' => $activity], 'description' => ['en' => 'Planned demo activity: '.$activity.'. Timing and arrangements are illustrative.']]);
                        }
                    }
                    if ($p->departures()->where('starts_at', '>', now()->addDays(2))->exists()) {
                        continue;
                    }
                    for ($n = 0; $n < 3; $n++) {
                        $start = Carbon::now('Asia/Amman')->addDays(7 + $i + $n * 14)->setTime(9, 0);
                        $end = $p->duration_days === 1 ? $start->copy()->addHours(8) : $start->copy()->addDays($p->duration_days - 1)->setTime(17, 0);
                        $p->departures()->firstOrCreate(['starts_at' => $start->copy()->setTimezone(config('app.timezone'))], [
                            'ends_at' => $end->setTimezone(config('app.timezone')), 'capacity' => $p->capacity ?? 12,
                            'price_per_person' => $p->price_per_person, 'is_active' => true]);
                    }
                }
            });
        }
    }
}
