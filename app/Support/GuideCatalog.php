<?php

namespace App\Support;

use App\Models\Booking;
use App\Models\TourGuide;

class GuideCatalog
{
    const LANGUAGES = ['Arabic', 'English', 'French', 'German', 'Spanish', 'Italian', 'Russian', 'Turkish', 'Chinese', 'Japanese'];

    const SPECIALTIES = ['History', 'Culture', 'Nature', 'Adventure', 'Food', 'Family', 'Photography'];

    public static function published()
    {
        return PublicContent::approved(TourGuide::query())->whereNotNull('hourly_price')->whereNotNull('daily_price')
            ->where(function ($q) {
                $q->whereNotNull('demo_key')->orWhere(function ($q) {
                    $q->whereNotNull('license_reviewed_at')->whereJsonLength('images', '>', 0)
                        ->whereHas('owner.user', fn ($u) => $u->whereNotNull('email')->where('email', '!=', '')->whereNotNull('phone')->where('phone', '!=', ''));
                });
            })
            ->with(['places' => fn ($q) => $q->where('places.is_active', true)->whereHas('governorate', fn ($g) => $g->where('is_active', true))]);
    }

    public static function managed(Booking $b): bool
    {
        return $b->booking_type === 'tour_guide' && $b->tour_guide_id && $b->guide_request_status !== null && ($b->booking_details['test_mode'] ?? false) === true;
    }

    public static function overlaps(int $guideId, $start, $end, ?int $except = null, bool $lock = false): bool
    {
        $q = Booking::where('tour_guide_id', $guideId)->where('booking_type', 'tour_guide')
            ->where('starts_at', '<', $end)->where('ends_at', '>', $start)
            ->where(function ($q) {
                $q->whereIn('status', ['confirmed', 'completed'])
                    ->orWhere(fn ($q) => $q->where('status', 'pending')->where('guide_request_status', 'approved'));
            });
        if ($except) {
            $q->where('id', '!=', $except);
        }
        if ($lock) {
            $q->lockForUpdate();
        }

        return $q->first(['id']) !== null;
    }
}
