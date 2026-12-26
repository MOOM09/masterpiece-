<?php

namespace App\Support;

use App\Models\Booking;
use Illuminate\Support\Carbon;

class BookingPolicy
{
    public static function deadline(Booking $b): ?Carbon
    {
        if ($b->booking_type === 'hotel' && ! empty($b->booking_details['check_in'])) {
            try {
                return Carbon::createFromFormat('Y-m-d H:i:s', $b->booking_details['check_in'].' 15:00:00', 'Asia/Amman')->subHours(48);
            } catch (\Throwable $e) {
                return null;
            }
        }

        return $b->starts_at?->copy()->subHours(48);
    }

    public static function canCancel(Booking $b): bool
    {
        return $b->status === 'confirmed' && self::deadline($b)?->gte(now()) && ! filled($b->booking_details['refund_state'] ?? null);
    }

    public static function flightDates(array $offer): array
    {
        $segments = collect($offer['slices'] ?? [])->flatMap(fn ($s) => $s['segments'] ?? [])->values();
        if ($segments->isEmpty()) {
            return [null, null];
        }
        $parse = function ($v, $airport, $zone) {
            if (! is_string($v) || $v === '') {
                return null;
            }
            if (preg_match('/(?:Z|[+-]\d{2}:\d{2})$/i', $v)) {
                return Carbon::parse($v)->setTimezone(config('app.timezone'));
            }
            if (in_array($airport, ['AMM', 'ADJ', 'AQJ'], true)) {
                $zone = 'Asia/Amman';
            }
            if (! is_string($zone) || ! in_array($zone, \DateTimeZone::listIdentifiers(), true)) {
                return null;
            }

            return Carbon::parse($v, $zone)->setTimezone(config('app.timezone'));
        };
        try {
            $first = $segments->first();
            $last = $segments->last();

            return [$parse($first['departing_at'] ?? null, $first['origin'] ?? null, $first['origin_timezone'] ?? null),
                $parse($last['arriving_at'] ?? null, $last['destination'] ?? null, $last['destination_timezone'] ?? null)];
        } catch (\Throwable $e) {
            return [null, null];
        }
    }
}
