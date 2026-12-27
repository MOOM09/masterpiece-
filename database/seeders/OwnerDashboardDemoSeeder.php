<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OwnerDashboardDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local') || DB::connection()->getDatabaseName() !== 'visit_jordan') {
            throw new RuntimeException('Demo data is restricted to the local visit_jordan database.');
        }

        DB::transaction(function () {
            $user = User::where('email', 'owner-demo@example.invalid')->lockForUpdate()->firstOrFail();
            $owner = $user->owner;
            if (! $user->isOwner() || $owner?->approval_status !== 'approved') {
                throw new RuntimeException('Approved demo owner required.');
            }
            $hotel = $owner->hotels()->where('approval_status', 'approved')->whereNull('external_provider')->where('name->en', 'Demo Amman Hotel')->firstOrFail();
            $restaurant = $owner->restaurants()->where('approval_status', 'approved')->whereNull('external_provider')->where('name->en', 'Demo Jordan Restaurant')->firstOrFail();
            $email = 'vj-dashboard-demo-guest@example.invalid';
            $guest = User::where('email', $email)->first();
            if (! $guest) {
                $guest = new User;
                $guest->forceFill(['first_name' => 'Dashboard', 'last_name' => 'Demo Guest', 'email' => $email, 'phone' => '+12025550199', 'country' => 'JO', 'password' => Str::random(64), 'role' => 'user', 'is_active' => false, 'preferred_language' => 'en'])->save();
            }
            if (! $guest->isUser() || $guest->is_active || $guest->first_name !== 'Dashboard' || $guest->last_name !== 'Demo Guest') {
                throw new RuntimeException('Demo guest account collision.');
            }
            $now = now('Asia/Amman');
            $created = 0;
            for ($i = 0; $i < 48; $i++) {
                $key = 'vj-owner-dashboard-demo-v1-'.$i;
                if (Booking::where('partner_owner_id', $owner->id)->where('booking_details->dashboard_demo_key', $key)->exists()) {
                    continue;
                }
                $isHotel = $i % 2 === 0;
                $date = $i < 32 ? $now->copy()->subDays($i % 14 + 1) : $now->copy()->startOfMonth()->subDays(($i - 32) * 2 + 1);
                $date = $date->timezone(config('app.timezone'));
                $status = ['completed', 'completed', 'confirmed', 'completed', 'pending', 'cancelled', 'completed', 'confirmed'][$i % 8];
                $start = in_array($status, ['confirmed', 'pending'], true) ? $now->copy()->addDays($i % 7 + 1)->timezone(config('app.timezone')) : $date->copy()->addHours(1);
                $amount = $isHotel ? 80 + ($i % 9) * 15 : 18 + ($i % 7) * 6;
                $booking = new Booking;
                $booking->forceFill(['user_id' => $guest->id, 'booking_type' => $isHotel ? 'hotel' : 'restaurant', 'booking_source' => 'local', 'hotel_id' => $isHotel ? $hotel->id : null, 'restaurant_id' => $isHotel ? null : $restaurant->id, 'starts_at' => $start, 'ends_at' => $start->copy()->addHours($isHotel ? 24 : 2), 'party_size' => 2, 'total_amount' => $amount, 'currency' => 'JOD', 'status' => $status, 'booking_details' => ['test_mode' => true, 'dashboard_demo_key' => $key], 'notes' => 'Educational demo only; no real reservation.', 'created_at' => $date, 'updated_at' => $date])->save();
                if ((int) $booking->partner_owner_id !== (int) $owner->id) {
                    throw new RuntimeException('Unexpected booking owner.');
                }
                if ($status !== 'pending') {
                    (new Payment)->forceFill(['booking_id' => $booking->id, 'provider' => 'dashboard_demo', 'provider_payment_id' => $key, 'amount' => $amount, 'currency' => 'JOD', 'status' => $status === 'cancelled' ? 'refunded' : 'paid', 'refunded_amount' => $status === 'cancelled' ? $amount : 0, 'paid_at' => $date, 'created_at' => $date, 'updated_at' => $date])->save();
                }
                if ($status === 'completed' && $booking->ends_at->isPast()) {
                    (new Review)->forceFill(['booking_id' => $booking->id, 'rating' => $i % 3 === 0 ? 4 : 5, 'comment' => 'Educational demo review.', 'is_active' => true])->save();
                }
                $created++;
            }
            $this->command?->info("Created {$created} demo bookings. No payment provider was contacted.");
        });
    }
}
