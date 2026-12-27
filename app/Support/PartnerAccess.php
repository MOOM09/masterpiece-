<?php

namespace App\Support;

use App\Models\Booking;
use App\Models\Owner;
use Illuminate\Http\Request;

class PartnerAccess
{
    public static function owner(Request $r): Owner
    {
        $u = $r->user();
        abort_unless($u?->is_active && $u->isOwner() && $u->isFullyVerified() && $u->owner?->approval_status === 'approved', 403);

        return $u->owner;
    }

    public static function bookingOwner(Booking $b): ?int
    {
        if ($b->booking_source !== 'local') {
            return null;
        }
        $id = match ($b->booking_type) {
            'hotel' => $b->hotel?->owner_id,
            'restaurant' => $b->restaurant?->owner_id,
            'tour_guide' => $b->tourGuide?->owner_id,
            'tourism_program' => $b->tourismProgram?->company?->owner_id,
            'flight' => $b->localFlight?->company?->owner_id,
            default => null,
        };

        return $id ? (int) $id : null;
    }

    public static function bookings(Owner $owner)
    {
        return OwnerWorkspace::scope(Booking::query()->where('booking_source', 'local')->where('partner_owner_id', $owner->id), $owner);
    }

    public static function money($payments): array
    {
        $totals = [];
        foreach ($payments as $p) {
            $c = $p->currency;
            $totals[$c] ??= ['gross' => 0, 'refunds' => 0, 'commission' => 0, 'net' => 0];
            // Integers in thousandths; commission rounded once per payment to currency precision.
            $gross = (int) round((float) $p->amount * 1000);
            $refund = min($gross, max(0, (int) round((float) $p->refunded_amount * 1000)));
            $remaining = $gross - $refund;
            $bps = (int) $p->booking->commission_bps;
            $step = in_array($c, ['JPY', 'KRW', 'VND', 'CLP', 'XAF', 'XOF', 'XPF', 'RWF', 'UGX', 'BIF', 'DJF', 'GNF', 'KMF', 'PYG', 'VUV', 'MGA'], true) ? 1000 : (in_array($c, ['JOD', 'BHD', 'KWD', 'OMR', 'TND'], true) ? 1 : 10);
            $fee = min($remaining, (int) round($remaining * $bps / 10000 / $step) * $step);
            $totals[$c]['gross'] += $gross;
            $totals[$c]['refunds'] += $refund;
            $totals[$c]['commission'] += $fee;
            $totals[$c]['net'] += $remaining - $fee;
        }

        return $totals;
    }
}
