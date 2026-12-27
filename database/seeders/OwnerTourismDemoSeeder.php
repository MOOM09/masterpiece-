<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\TourismProgram;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OwnerTourismDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local') || DB::connection()->getDatabaseName() !== 'visit_jordan') {
            throw new RuntimeException('Local demo database required.');
        }

        DB::transaction(function () {
            $user = User::where('email', 'tourism-demo@example.invalid')->lockForUpdate()->firstOrFail();
            $owner = $user->owner;
            if (! $user->isOwner() || $owner?->approval_status !== 'approved') {
                throw new RuntimeException('Approved demo owner required.');
            }
            $company = $owner->companies()->where('type', 'tourism')->where('email', $user->email)->where('approval_status', 'approved')->where('is_active', true)->firstOrFail();
            $guest = User::where('email', 'vj-dashboard-demo-guest@example.invalid')->first();
            if (! $guest) {
                $guest = new User;
                $guest->forceFill(['first_name' => 'Dashboard', 'last_name' => 'Demo Guest', 'email' => 'vj-dashboard-demo-guest@example.invalid', 'phone' => '+12025550199', 'country' => 'JO', 'password' => Str::random(64), 'role' => 'user', 'is_active' => false, 'preferred_language' => 'en'])->save();
            }
            if (! $guest->isUser() || $guest->is_active || $guest->first_name !== 'Dashboard' || $guest->last_name !== 'Demo Guest') {
                throw new RuntimeException('Demo guest account collision.');
            }
            $now = now('Asia/Amman');
            $programs = [
                ['Petra & Wadi Rum Adventure', 3, 180, 'maan', ['Petra visit', 'Wadi Rum exploration', 'Desert sunrise']],
                ['Amman City Tour', 1, 35, 'amman', ['Citadel and downtown']],
                ['Dead Sea Escape', 2, 95, 'amman', ['Dead Sea excursion', 'Return to Amman']],
                ['Jerash & Ajloun', 1, 45, 'amman', ['Jerash and Ajloun excursion']],
                ['Aqaba Adventure', 3, 160, 'aqaba', ['City tour', 'Beach visit', 'Coastal walk']],
                ['Madaba & Mount Nebo', 1, 40, 'amman', ['Madaba and Mount Nebo excursion']],
                ['Jordan Highlights', 7, 450, 'maan', ['Petra arrival', 'Treasury', 'Petra trails', 'Little Petra', 'Wadi Rum', 'Desert walk', 'Return']],
                ['Dana Nature Experience', 2, 85, 'maan', ['Dana excursion', 'Nature walk']],
            ];
            $created = 0;
            for ($i = 0; $i < 24; $i++) {
                [$name, $days, $price, $city, $activities] = $programs[$i % 8];
                $number = 'vj-owner-tourism-demo-v1-'.($i % 8);
                $program = TourismProgram::where('demo_key', $number)->first();
                if (! $program) {
                    $program = new TourismProgram;
                    $program->forceFill(['demo_key' => $number, 'company_id' => $company->id, 'name' => ['en' => $name], 'description' => ['en' => 'Fictional educational itinerary. No real reservation.'], 'duration_days' => $days, 'price_per_person' => $price, 'capacity' => 20, 'destinations' => [$city], 'inclusions' => ['transport', 'activities'], 'images' => [match ($city) {'amman' => 'images/downtown.webp', 'aqaba' => 'images/aqba.webp', default => 'images/petra.webp'}], 'approval_status' => 'approved', 'is_active' => true])->save();
                    foreach ($activities as $day => $activity) {
                        $program->activities()->create(['day_number' => $day + 1, 'activity_order' => 1, 'destination' => $city, 'name' => ['en' => $activity], 'description' => ['en' => 'Illustrative demo activity.']]);
                    }
                }
                if ((int) $program->company_id !== (int) $company->id) {
                    throw new RuntimeException('Demo program collision.');
                }
                $existing = Booking::where('partner_owner_id', $owner->id)->where('booking_details->dashboard_demo_key', 'vj-tourism-demo-v1-'.$i.'-0')->first();
                $start = ($i < 8 ? $now->copy()->startOfMonth()->subDays($i + 8) : ($i < 16 ? $now->copy()->subDays($i - 2) : $now->copy()->addDays($i - 15)))->setTime(9, 0)->timezone(config('app.timezone'));
                $departure = $existing ? $program->departures()->findOrFail($existing->program_departure_id) : $program->departures()->firstOrCreate(['starts_at' => $start], ['ends_at' => $start->copy()->addDays($days - 1)->addHours(8), 'capacity' => 20, 'price_per_person' => $price, 'is_active' => true]);
                for ($j = 0; $j < 2; $j++) {
                    $key = 'vj-tourism-demo-v1-'.$i.'-'.$j;
                    if (Booking::where('partner_owner_id', $owner->id)->where('booking_details->dashboard_demo_key', $key)->exists()) {
                        continue;
                    }
                    $date = $departure->starts_at->copy()->subDays(2)->min($now->copy()->timezone(config('app.timezone'))->subHours(1));
                    $status = $j === 1 && $i % 5 === 0 ? 'cancelled' : ($departure->ends_at->isPast() ? 'completed' : ($j === 1 && $i % 3 === 0 ? 'pending' : 'confirmed'));
                    $party = $j + 1;
                    $amount = (float) $departure->price_per_person * $party;
                    $booking = new Booking;
                    $booking->forceFill(['user_id' => $guest->id, 'booking_type' => 'tourism_program', 'booking_source' => 'local', 'tourism_program_id' => $program->id, 'program_departure_id' => $departure->id, 'starts_at' => $departure->starts_at, 'ends_at' => $departure->ends_at, 'party_size' => $party, 'currency' => 'JOD', 'total_amount' => $amount, 'status' => $status, 'booking_details' => ['test_mode' => true, 'dashboard_demo_key' => $key, 'program_name' => $name, 'company_id' => $company->id, 'destinations' => $program->destinations, 'inclusions' => $program->inclusions], 'notes' => 'Educational demo only; no real reservation.', 'created_at' => $date, 'updated_at' => $date])->save();
                    if ((int) $booking->partner_owner_id !== (int) $owner->id) {
                        throw new RuntimeException('Unexpected booking owner.');
                    }
                    if ($status !== 'pending') {
                        (new Payment)->forceFill(['booking_id' => $booking->id, 'provider' => 'dashboard_demo', 'provider_payment_id' => $key, 'amount' => $amount, 'currency' => 'JOD', 'status' => $status === 'cancelled' ? 'refunded' : 'paid', 'refunded_amount' => $status === 'cancelled' ? $amount : 0, 'paid_at' => $date, 'created_at' => $date, 'updated_at' => $date])->save();
                    }
                    $created++;
                }
            }
            $this->command?->info("8 demo programs; 24 demo departures; {$created} new demo bookings. No payment provider contacted.");
        });
    }
}
