<?php

namespace App\Services\AI;

use App\Services\HotelbedsService;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class TourismHotelService
{
    public function __construct(
        private readonly HotelbedsService $hotelbeds
    ) {}

    public function search(
        string $city,
        string $checkIn,
        string $checkOut,
        int $adults = 1
    ): array {
        $input = validator([
            'city' => $city,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'adults' => $adults,
        ], [
            'city' => 'required|in:amman,aqaba,maan',
            'check_in' => 'required|date_format:Y-m-d|after_or_equal:today|before_or_equal:'.today()->addYear()->toDateString(),
            'check_out' => 'required|date_format:Y-m-d|after:check_in',
            'adults' => 'required|integer|min:1|max:4',
        ])->validate();

        $nights = (int) Carbon::parse($checkIn)
            ->diffInDays(Carbon::parse($checkOut));

        abort_unless($nights >= 1 && $nights <= 30, 422);

        $result = [
            'source' => 'hotelbeds_test',
            'city' => $city,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'adults' => $adults,
            'nights' => $nights,
            'status' => 'unavailable',
            'hotels' => [],
            'notice' => 'Test environment prices only. Amounts are for the entire stay, not per night. Confirm prices and availability before booking.',
        ];

        if (! $this->hotelbeds->configured()) {
            return $result;
        }

        try {
            $hotels = collect($this->hotelbeds->availability($input))
                ->map(fn ($hotel) => $this->hotelbeds->normalize($hotel, $input))
                ->filter()
                ->unique('id')
                ->sort(fn ($a, $b) => strcmp($a['currency'], $b['currency'])
                    ?: ((float) $a['amount'] <=> (float) $b['amount']))
                ->take(8)
                ->map(fn ($hotel) => [
                    'name' => $hotel['name'],
                    'stars' => $hotel['stars'],
                    'location' => $hotel['location'],
                    'latitude' => $hotel['latitude'],
                    'longitude' => $hotel['longitude'],
                    'stay_total' => $hotel['amount'],
                    'currency' => $hotel['currency'],
                ])
                ->values()
                ->all();

            $result['hotels'] = $hotels;
            $result['status'] = $hotels ? 'available' : 'no_results';
        } catch (HttpExceptionInterface) {
            return $result;
        }

        return $result;
    }
}
