<?php

namespace App\Services\AI;

use App\Models\Event;
use App\Models\Governorate;
use App\Models\Hotel;
use App\Models\Place;
use App\Models\Restaurant;
use App\Support\GuideCatalog;
use App\Support\ProgramCatalog;
use App\Support\PublicContent;
use Illuminate\Database\Eloquent\Builder;

class TourismContextService
{
    public function build(?int $governorateId = null): array
    {
        return [
            'governorates' => Governorate::query()
                ->where('is_active', true)
                ->orderBy('id')
                ->limit(12)
                ->get(['id', 'name', 'slug', 'latitude', 'longitude'])
                ->toArray(),

            'places' => $this->regional(Place::query(), $governorateId)
                ->limit(30)
                ->get([
                    'id', 'name', 'slug', 'description', 'governorate_id',
                    'entrance_fee', 'latitude', 'longitude',
                ])
                ->toArray(),

            'hotels' => $this->regional(PublicContent::approved(Hotel::query()), $governorateId)
                ->with(['rooms' => fn ($query) => $query
                    ->where('is_active', true)
                    ->where('stock', '>', 0)->orderBy('nightly_price')->orderBy('id')->limit(3)
                    ->select([
                        'id', 'hotel_id', 'name',
                        'nightly_price', 'currency', 'max_adults',
                    ])])
                ->limit(10)
                ->get([
                    'id', 'name', 'governorate_id',
                    'stars', 'latitude', 'longitude',
                ])
                ->toArray(),

            'restaurants' => $this->regional(PublicContent::approved(Restaurant::query()), $governorateId)
                ->limit(15)
                ->get([
                    'id', 'name', 'governorate_id',
                    'cuisine_type', 'average_meal_price',
                    'latitude', 'longitude',
                ])
                ->toArray(),

            'events' => $this->regional(Event::query(), $governorateId)
                ->whereDate('end_date', '>=', today('Asia/Amman'))
                ->reorder('start_date')
                ->limit(10)
                ->get([
                    'id', 'name', 'governorate_id',
                    'start_date', 'end_date', 'location',
                    'is_free', 'ticket_price',
                ])
                ->toArray(),

            'guides' => GuideCatalog::published()->without('places')
                ->when($governorateId !== null, fn ($query) => $query->whereJsonContains('governorate_ids', $governorateId))
                ->orderBy('id')->limit(10)
                ->get(['id', 'first_name', 'last_name', 'languages', 'governorate_ids', 'daily_price', 'max_guests'])->toArray(),

            'programs' => ProgramCatalog::published()
                ->when($governorateId !== null, fn ($query) => $query->whereHas('activities.place', fn ($places) => $places->where('places.is_active', true)->where('places.governorate_id', $governorateId)))
                ->orderBy('id')->limit(10)
                ->get(['id', 'name', 'duration_days', 'price_per_person', 'destinations', 'inclusions'])->toArray(),

            'pricing_notice' => 'Listed prices are estimates, not live quotes. Room and program availability must be confirmed before booking.',
        ];
    }

    private function regional(
        Builder $query,
        ?int $governorateId
    ): Builder {
        return $query
            ->where('is_active', true)
            ->whereHas('governorate', fn ($region) => $region
                ->where('is_active', true))
            ->when($governorateId !== null, fn ($builder) => $builder
                ->where('governorate_id', $governorateId))
            ->orderBy('id');
    }
}
