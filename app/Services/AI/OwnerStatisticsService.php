<?php

namespace App\Services\AI;

use App\Models\Owner;
use App\Models\Payment;
use App\Support\PartnerAccess;
use Carbon\CarbonInterface;

class OwnerStatisticsService
{
    public function snapshot(Owner $owner): array
    {
        $now = now('Asia/Amman');
        $month = $now->copy()->startOfMonth();
        $previous = $month->copy()->subMonthNoOverflow();

        return [
            'timezone' => 'Asia/Amman',
            'generated_at' => $now->toIso8601String(),
            'business_name' => \App\Support\OwnerWorkspace::current($owner)['name'] ?? $owner->business_name,
            'today' => $this->period(
                $owner,
                $now->copy()->startOfDay(),
                $now
            ),
            'current_month' => $this->period(
                $owner,
                $month,
                $now
            ),
            'previous_month' => $this->period(
                $owner,
                $previous,
                $month
            ),
            'current_year' => $this->period(
                $owner,
                $now->copy()->startOfYear(),
                $now
            ),
        ];
    }

    private function period(
        Owner $owner,
        CarbonInterface $from,
        CarbonInterface $to
    ): array {
        $start = $from->copy()->setTimezone(config('app.timezone'));
        $end = $to->copy()->setTimezone(config('app.timezone'));

        $bookings = PartnerAccess::bookings($owner)
            ->where('created_at', '>=', $start)
            ->where('created_at', '<', $end);

        $byStatus = (clone $bookings)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn ($value) => (int) $value)
            ->all();

        $byType = (clone $bookings)
            ->selectRaw('booking_type, COUNT(*) as total')
            ->groupBy('booking_type')
            ->pluck('total', 'booking_type')
            ->map(fn ($value) => (int) $value)
            ->all();

        $payments = Payment::query()
            ->whereIn('booking_id', PartnerAccess::bookings($owner)->select('id'))
            ->whereIn('status', ['paid', 'partially_refunded', 'refunded'])
            ->where('paid_at', '>=', $start)
            ->where('paid_at', '<', $end)
            ->with('booking:id,commission_bps')
            ->lazyById(500);

        $money = PartnerAccess::money($payments);

        foreach ($money as $currency => $totals) {
            foreach ($totals as $key => $amount) {
                $money[$currency][$key] = $amount / 1000;
            }
        }

        return [
            'from' => $from->toIso8601String(),
            'to' => $to->toIso8601String(),
            'booking_count' => array_sum($byStatus),
            'bookings_by_status' => $byStatus,
            'bookings_by_type' => $byType,
            'revenue_by_currency' => $money,
        ];
    }
}
