<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\LocalFlight;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OwnerAirlineDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local') || DB::connection()->getDatabaseName() !== 'visit_jordan') {
            throw new RuntimeException('Local demo database required.');
        }

        DB::transaction(function () {
            $user = User::where('email', 'airline-demo@example.invalid')->lockForUpdate()->firstOrFail();
            $owner = $user->owner;
            if (! $user->isOwner() || $owner?->approval_status !== 'approved') {
                throw new RuntimeException('Approved demo owner required.');
            }
            $company = $owner->companies()->where('type', 'airline')->where('email', $user->email)->where('approval_status', 'approved')->where('is_active', true)->firstOrFail();
            $guest = User::where('email', 'vj-dashboard-demo-guest@example.invalid')->first();
            if (! $guest) {
                $guest = new User;
                $guest->forceFill(['first_name' => 'Dashboard', 'last_name' => 'Demo Guest', 'email' => 'vj-dashboard-demo-guest@example.invalid', 'phone' => '+12025550199', 'country' => 'JO', 'password' => Str::random(64), 'role' => 'user', 'is_active' => false, 'preferred_language' => 'en'])->save();
            }
            if (! $guest->isUser() || $guest->is_active || $guest->first_name !== 'Dashboard' || $guest->last_name !== 'Demo Guest') {
                throw new RuntimeException('Demo guest account collision.');
            }
            $now = now('Asia/Amman');
            $routes = [['AMM', 'DXB'], ['CAI', 'AMM'], ['AMM', 'IST'], ['AQJ', 'AMM']];
            $created = 0;
            for ($i = 0; $i < 24; $i++) {
                $number = 'VJDEMO'.($i + 101);
                $flight = LocalFlight::where('company_id', $company->id)->where('flight_number', $number)->first();
                if (! $flight) {
                    [$origin, $destination] = $routes[$i % count($routes)];
                    $start = ($i < 8 ? $now->copy()->startOfMonth()->subDays($i + 2) : ($i < 16 ? $now->copy()->subDays($i - 7) : $now->copy()->addDays($i - 15)))->setTime(12, 0)->timezone(config('app.timezone'));
                    $flight = LocalFlight::create(['company_id' => $company->id, 'flight_number' => $number, 'origin' => $origin, 'destination' => $destination, 'starts_at' => $start, 'ends_at' => $start->copy()->addHours(3), 'capacity' => 40 + ($i % 4) * 20, 'price_per_person' => 80 + ($i % 6) * 25, 'is_active' => true]);
                }
                for ($j = 0; $j < 2; $j++) {
                    $key = 'vj-airline-demo-v1-'.$i.'-'.$j;
                    if (Booking::where('partner_owner_id', $owner->id)->where('booking_details->dashboard_demo_key', $key)->exists()) {
                        continue;
                    }
                    $date = $flight->starts_at->copy()->subDays(2)->min($now->copy()->timezone(config('app.timezone'))->subHours(1));
                    $status = $j === 1 && $i % 5 === 0 ? 'cancelled' : ($flight->ends_at->isPast() ? 'completed' : ($j === 1 && $i % 3 === 0 ? 'pending' : 'confirmed'));
                    $party = $j + 1;
                    $amount = (float) $flight->price_per_person * $party;
                    $booking = new Booking;
                    $booking->forceFill(['user_id' => $guest->id, 'booking_type' => 'flight', 'booking_source' => 'local', 'local_flight_id' => $flight->id, 'starts_at' => $flight->starts_at, 'ends_at' => $flight->ends_at, 'party_size' => $party, 'currency' => 'JOD', 'total_amount' => $amount, 'status' => $status, 'booking_details' => ['test_mode' => true, 'dashboard_demo_key' => $key, 'flight_number' => $number, 'origin' => $flight->origin, 'destination' => $flight->destination, 'airline' => 'Jordan Demo Airlines'], 'notes' => 'Educational demo only; no real reservation.', 'created_at' => $date, 'updated_at' => $date])->save();
                    if ((int) $booking->partner_owner_id !== (int) $owner->id) {
                        throw new RuntimeException('Unexpected booking owner.');
                    }
                    if ($status !== 'pending') {
                        (new Payment)->forceFill(['booking_id' => $booking->id, 'provider' => 'dashboard_demo', 'provider_payment_id' => $key, 'amount' => $amount, 'currency' => 'JOD', 'status' => $status === 'cancelled' ? 'refunded' : 'paid', 'refunded_amount' => $status === 'cancelled' ? $amount : 0, 'paid_at' => $date, 'created_at' => $date, 'updated_at' => $date])->save();
                    }
                    $created++;
                }
            }
            $this->command?->info("24 demo flights; {$created} new demo bookings. No payment provider contacted.");
        });
    }
}
