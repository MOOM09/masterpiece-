<?php

namespace Database\Seeders;

use App\Models\Governorate;
use App\Models\Owner;
use App\Models\Place;
use App\Models\TourGuide;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TourGuideDemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(GovernorateSeeder::class);
        $govs = Governorate::where('is_active', true)->orderBy('id')->pluck('id')->map(fn ($id) => (int) $id)->all();
        if (! $govs) {
            return;
        }
        $names = ['Ahmad', 'Sara', 'Omar', 'Lina', 'Yousef', 'Nour', 'Khaled', 'Rana', 'Zaid', 'Maya', 'Ali', 'Hala', 'Sami', 'Dina', 'Tariq'];
        $languages = [['Arabic', 'English'], ['Arabic', 'English', 'French'], ['Arabic', 'English', 'German'], ['Arabic', 'Spanish'], ['Arabic', 'English', 'Italian']];
        $specialties = [['History', 'Culture'], ['Nature', 'Adventure'], ['Food', 'Culture'], ['Family', 'History'], ['Photography', 'Nature']];
        foreach ($names as $i => $name) {
            DB::transaction(function () use ($i, $name, $govs, $languages, $specialties) {
                $key = 'vj-guide-demo-'.($i + 1);
                if (TourGuide::where('demo_key', $key)->exists()) {
                    return;
                }
                $email = $key.'@example.invalid';
                // Never reuse a real account or overwrite an existing account's permissions.
                $phone = '+120255501'.str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
                if (User::where('email', $email)->orWhere('phone', $phone)->exists()) {
                    return;
                }
                $u = new User;
                $u->forceFill(['first_name' => $name, 'last_name' => 'Demo '.($i + 1), 'email' => $email,
                    'phone' => $phone, 'country' => 'JO',
                    'password' => Str::random(64), 'role' => 'owner', 'is_active' => true, 'preferred_language' => 'en',
                    'email_verified_at' => now(), 'phone_verified_at' => now()])->save();
                $owner = new Owner(['user_id' => $u->id, 'business_name' => 'Demo guide '.($i + 1)]);
                $owner->forceFill(['approval_status' => 'approved'])->save();
                $ids = $i % 5 === 0 ? $govs : array_values(array_unique([$govs[$i % count($govs)], $govs[($i + 3) % count($govs)], $govs[($i + 7) % count($govs)]]));
                $g = new TourGuide;
                $g->forceFill(['owner_id' => $owner->id, 'first_name' => $name, 'last_name' => 'Demo '.($i + 1),
                    'demo_key' => $key, 'bio' => ['en' => 'Fictional guide for educational booking and payment demonstrations. Not a real licensed guide.'],
                    'qualification' => ['en' => 'Illustrative training profile (not an actual qualification).'],
                    'years_of_experience' => 2 + $i % 12, 'languages' => $languages[$i % count($languages)],
                    'specialties' => $specialties[$i % count($specialties)], 'governorate_ids' => $ids,
                    'hourly_price' => 12 + $i * 2, 'daily_price' => 70 + $i * 9, 'price' => 70 + $i * 9, 'price_unit' => 'day',
                    'max_guests' => 1 + $i % 10, 'approval_status' => 'approved', 'is_active' => true])->save();
                $g->places()->sync(Place::whereIn('governorate_id', $ids)->where('is_active', true)->limit(8)->pluck('id')->all());
            });
        }
    }
}
