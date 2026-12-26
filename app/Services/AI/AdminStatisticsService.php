<?php

namespace App\Services\AI;

use App\Models\Booking;
use App\Models\Owner;
use App\Models\OwnerWebsite;
use App\Models\Payment;
use App\Models\User;
use App\Support\PartnerAccess;
use Carbon\CarbonInterface;

class AdminStatisticsService
{
    public function snapshot(): array
    {
        $now = now('Asia/Amman');
        $month = $now->copy()->startOfMonth();
        $previous = $month->copy()->subMonthNoOverflow();

        return [
            'timezone' => 'Asia/Amman',
            'generated_at' => $now->toIso8601String(),
            'environment' => app()->environment(),

            'accounts' => [
                'total' => User::count(),
                'travelers' => User::where('role', 'user')->count(),
                'owners' => User::where('role', 'owner')->count(),
                'active' => User::where('is_active', true)->count(),
                'approved_owners' => Owner::where('approval_status', 'approved')->count(),
                'pending_owners' => Owner::where('approval_status', 'pending')->count(),
            ],

            'websites' => $this->websites(),

            'today' => $this->period(
                $now->copy()->startOfDay(),
                $now
            ),

            'current_month' => $this->period(
                $month,
                $now
            ),

            'previous_month' => $this->period(
                $previous,
                $month
            ),

            'current_year' => $this->period(
                $now->copy()->startOfYear(),
                $now
            ),
        ];
    }

    private function websites(): array
    {
        $now = now();

        $sites = OwnerWebsite::query();

        $published = (clone $sites)
            ->where('is_published', true)
            ->where('is_active', true);

        return [
            'total' => (clone $sites)->count(),

            'ai_generated' => (clone $sites)
                ->whereNotNull('ai_generated_at')->count(),

            'ai_generated_published' => (clone $sites)
                ->whereNotNull('ai_generated_at')
                ->where('is_published', true)->count(),

            'published' => (clone $sites)
                ->where('is_published', true)->count(),

            'disabled' => (clone $sites)
                ->where('is_active', false)->count(),

            'active_trials' => (clone $published)
                ->where('trial_ends_at', '>', $now)
                ->where(function ($query) use ($now) {
                    $query->whereNull('paid_until')
                        ->orWhere('paid_until', '<=', $now);
                })->count(),

            'active_paid_periods' => (clone $published)
                ->where('paid_until', '>', $now)->count(),

            'expired' => (clone $sites)
                ->whereNotNull('trial_started_at')
                ->where('trial_ends_at', '<=', $now)
                ->where(function ($query) use ($now) {
                    $query->whereNull('paid_until')
                        ->orWhere('paid_until', '<=', $now);
                })->count(),
        ];
    }

    private function period(
        CarbonInterface $from,
        CarbonInterface $to
    ): array {
        $start = $from->copy()->setTimezone(config('app.timezone'));
        $end = $to->copy()->setTimezone(config('app.timezone'));

        $bookings = Booking::query()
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

        $bySource = (clone $bookings)
            ->selectRaw('booking_source, COUNT(*) as total')
            ->groupBy('booking_source')
            ->pluck('total', 'booking_source')
            ->map(fn ($value) => (int) $value)
            ->all();

        $payments = Payment::query()
            ->whereIn('status', ['paid', 'partially_refunded', 'refunded'])
            ->where('paid_at', '>=', $start)
            ->where('paid_at', '<', $end)
            ->whereHas('booking');

        $localPartnerPayments = (clone $payments)
            ->whereHas('booking', function ($query) {
                $query->where('booking_source', 'local')
                    ->whereNotNull('partner_owner_id');
            });

        $allMoney = PartnerAccess::money(
            (clone $payments)
                ->with('booking:id,commission_bps')
                ->lazyById(500)
        );

        $partnerMoney = PartnerAccess::money(
            $localPartnerPayments
                ->with('booking:id,commission_bps')
                ->lazyById(500)
        );

        $allTotals = [];

        foreach ($allMoney as $currency => $totals) {
            $allTotals[$currency] = [
                'gross_payments' => $totals['gross'] / 1000,
                'refunds' => $totals['refunds'] / 1000,
                'payments_after_refunds' => ($totals['gross'] - $totals['refunds']) / 1000,
            ];
        }

        $partnerTotals = [];

        foreach ($partnerMoney as $currency => $totals) {
            $partnerTotals[$currency] = [
                'gross_payments' => $totals['gross'] / 1000,
                'refunds' => $totals['refunds'] / 1000,
                'platform_commission' => $totals['commission'] / 1000,
                'partner_net_revenue' => $totals['net'] / 1000,
            ];
        }

        return [
            'from' => $from->toIso8601String(),
            'to' => $to->toIso8601String(),
            'booking_count' => array_sum($byStatus),
            'bookings_by_status' => $byStatus,
            'bookings_by_type' => $byType,
            'bookings_by_source' => $bySource,
            'all_payments_by_currency' => $allTotals,
            'local_partner_finances_by_currency' => $partnerTotals,
        ];
    }
}
