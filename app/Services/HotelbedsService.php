<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class HotelbedsService
{
    public const LOCATIONS = [
        'amman' => ['name' => 'Amman', 'latitude' => 31.9539, 'longitude' => 35.9106, 'radius' => 15],
        'aqaba' => ['name' => 'Aqaba', 'latitude' => 29.5267, 'longitude' => 35.0078, 'radius' => 15],
        'maan' => ['name' => "Ma'an / Petra", 'latitude' => 30.3285, 'longitude' => 35.4444, 'radius' => 35],
    ];

    public function configured(): bool
    {
        return filled(config('services.hotelbeds.key')) && filled(config('services.hotelbeds.secret'))
            && rtrim((string) config('services.hotelbeds.base_url'), '/') === 'https://api.test.hotelbeds.com';
    }

    private function request(string $method, string $path, array $data = []): array
    {
        abort_unless($this->configured(), 503, 'Hotelbeds test credentials are missing or the host is not the test host.');
        $key = (string) config('services.hotelbeds.key');
        $secret = (string) config('services.hotelbeds.secret');
        try {
            $http = Http::baseUrl('https://api.test.hotelbeds.com')->acceptJson()->asJson()
                ->withHeaders(['Api-key' => $key, 'X-Signature' => hash('sha256', $key.$secret.time())])
                ->connectTimeout(8)->timeout(35);
            $response = match ($method) {
                'GET' => $http->get($path, $data),
                'DELETE' => $http->delete($path),
                'POST' => $http->post($path, $data),
            };
        } catch (ConnectionException $e) {
            throw new HttpException(503, 'Hotelbeds test service is temporarily unavailable.');
        }
        $body = $response->json();
        abort_unless($response->successful() && is_array($body) && empty($body['error']), 502, 'Hotelbeds could not complete the request. Search again or contact support.');

        return $body;
    }

    public function availability(array $input): array
    {
        $location = self::LOCATIONS[$input['city']];
        $key = 'hb-test-search:'.hash('sha256', json_encode([$input['city'], $input['check_in'], $input['check_out'], $input['adults']]));

        return Cache::remember($key, now()->addMinutes(2), function () use ($input, $location) {
            $body = $this->request('POST', '/hotel-api/1.0/hotels', [
                'stay' => ['checkIn' => $input['check_in'], 'checkOut' => $input['check_out']],
                'occupancies' => [['rooms' => 1, 'adults' => (int) $input['adults'], 'children' => 0]],
                'geolocation' => ['latitude' => $location['latitude'], 'longitude' => $location['longitude'], 'radius' => $location['radius'], 'unit' => 'km'],
            ]);

            return $body['hotels']['hotels'] ?? [];
        });
    }

    public function content(int $code): array
    {
        return Cache::remember('hb-test-content:'.$code, now()->addHours(6), fn () => $this->request('GET', '/hotel-content-api/1.0/hotels/'.$code.'/details', ['language' => 'ENG', 'useSecondaryLanguage' => 'false'])['hotel'] ?? []);
    }

    public function facilities(array $content): array
    {
        $facilities = $content['facilities'] ?? [];
        if (! $facilities) {
            return [];
        }
        $labels = [];
        $unresolved = [];
        foreach ($facilities as $facility) {
            if (($facility['indYesOrNo'] ?? null) === false) {
                continue;
            }
            $label = data_get($facility, 'description.content') ?? ($facility['description'] ?? null);
            if (is_string($label) && trim($label) !== '') {
                $labels[] = trim($label);
            } else {
                $unresolved[] = $facility;
            }
        }
        if (! $unresolved) {
            return array_slice(array_values(array_unique($labels)), 0, 60);
        }
        try {
            $dictionary = Cache::remember('hb-test-facility-dictionary', now()->addDay(), function () {
                $data = $this->request('GET', '/hotel-content-api/1.0/types/facilities', [
                    'language' => 'ENG', 'from' => 1, 'to' => 1000, 'useSecondaryLanguage' => 'false',
                ]);
                $map = [];
                foreach ($data['facilities'] ?? [] as $f) {
                    $label = data_get($f, 'description.content');
                    if (is_string($label) && $label !== '') {
                        $map[($f['facilityGroupCode'] ?? '').':'.($f['code'] ?? $f['facilityCode'] ?? '')] = $label;
                    }
                }

                return $map;
            });
            foreach ($unresolved as $f) {
                $label = $dictionary[($f['facilityGroupCode'] ?? '').':'.($f['facilityCode'] ?? '')] ?? null;
                if ($label) {
                    $labels[] = $label;
                }
            }
        } catch (HttpExceptionInterface $e) {
            // Facility descriptions are optional; availability and reservations still work.
        }

        return array_slice(array_values(array_unique($labels)), 0, 60);
    }

    public function images(array $content): array
    {
        return collect($content['images'] ?? [])->sortBy('order')->pluck('path')
            ->filter(fn ($p) => is_string($p) && preg_match('~^[a-zA-Z0-9_./-]+$~D', $p) && ! str_contains($p, '..'))
            ->unique()->take(12)->map(fn ($p) => 'https://photos.hotelbeds.com/giata/'.ltrim($p, '/'))->values()->all();
    }

    public function normalize(array $hotel, array $input): ?array
    {
        $currency = strtoupper((string) ($hotel['currency'] ?? ''));
        if (! preg_match('/^[A-Z]{3}$/D', $currency)) {
            return null;
        }
        $rates = [];
        foreach ($hotel['rooms'] ?? [] as $room) {
            foreach ($room['rates'] ?? [] as $rate) {
                $key = $rate['rateKey'] ?? '';
                if (! $key || isset($rates[$key]) || ! in_array($rate['rateType'] ?? '', ['BOOKABLE', 'RECHECK'], true)
                    || ! is_numeric($rate['net'] ?? null) || (float) $rate['net'] <= 0
                    || (int) ($rate['adults'] ?? 0) !== (int) $input['adults'] || (int) ($rate['rooms'] ?? 0) !== 1
                    || (int) ($rate['children'] ?? 0) !== 0 || ! empty($rate['packaging'])) {
                    continue;
                }
                $rates[$key] = [
                    'key' => $key, 'room_code' => $room['code'], 'room' => $room['name'], 'board' => $rate['boardName'] ?? 'Not specified',
                    'board_code' => $rate['boardCode'] ?? '', 'type' => $rate['rateType'], 'class' => $rate['rateClass'] ?? '',
                    'amount' => (string) $rate['net'], 'currency' => $currency, 'available' => $rate['allotment'] ?? null,
                    'policies' => $rate['cancellationPolicies'] ?? [], 'offers' => $rate['offers'] ?? [],
                ];
            }
        }
        if (! $rates) {
            return null;
        }
        $rates = collect($rates)->sortBy(fn ($r) => (float) $r['amount'])->values()->all();
        $stars = preg_match('/^([1-5])EST$/', $hotel['categoryCode'] ?? '', $m) ? (int) $m[1] : null;
        if (! $stars && preg_match('/([1-5])\s*(?:STARS?|\*)/i', $hotel['categoryName'] ?? '', $m)) {
            $stars = (int) $m[1];
        }

        return [
            'source' => 'external', 'id' => (int) $hotel['code'], 'name' => (string) $hotel['name'], 'stars' => $stars,
            'category' => $hotel['categoryName'] ?? 'Hotel', 'location' => $hotel['destinationName'] ?? self::LOCATIONS[$input['city']]['name'],
            'city' => $input['city'], 'description' => '', 'address' => '', 'images' => [],
            'latitude' => $hotel['latitude'] ?? null, 'longitude' => $hotel['longitude'] ?? null,
            'rates' => $rates, 'amount' => $rates[0]['amount'], 'currency' => $currency,
        ];
    }

    public function checkRate(array $rate, int $hotelCode): array
    {
        if ($rate['type'] === 'BOOKABLE') {
            return $rate;
        }
        $hotel = $this->request('POST', '/hotel-api/1.0/checkrates', ['rooms' => [['rateKey' => $rate['key']]]])['hotel'] ?? [];
        abort_unless((int) ($hotel['code'] ?? 0) === $hotelCode, 409, 'The selected hotel is no longer available.');
        foreach ($hotel['rooms'] ?? [] as $room) {
            foreach ($room['rates'] ?? [] as $fresh) {
                if (($room['code'] ?? null) === $rate['room_code'] && ($fresh['boardCode'] ?? null) === $rate['board_code']
                    && ($fresh['rateClass'] ?? '') === $rate['class'] && ($fresh['rateType'] ?? '') === 'BOOKABLE' && filled($fresh['rateKey'] ?? null) && is_numeric($fresh['net'] ?? null)) {
                    return array_replace($rate, ['key' => $fresh['rateKey'], 'type' => 'BOOKABLE', 'amount' => (string) $fresh['net'],
                        'currency' => strtoupper($hotel['currency'] ?? $rate['currency']),
                        'policies' => $fresh['cancellationPolicies'] ?? $rate['policies']]);
                }
            }
        }
        abort(409, 'The selected room rate is no longer available. Search again.');
    }

    public function book(string $rateKey, array $guests, string $reference): array
    {
        $paxes = array_map(fn ($g) => ['roomId' => 1, 'type' => 'AD', 'name' => $g['name'], 'surname' => $g['surname']], $guests);

        return $this->request('POST', '/hotel-api/1.0/bookings', [
            'holder' => $guests[0], 'rooms' => [['rateKey' => $rateKey, 'paxes' => $paxes]],
            'clientReference' => $reference, 'remark' => 'Visit Jordan educational test',
        ])['booking'] ?? [];
    }

    public function booking(string $reference): array
    {
        return $this->request('GET', '/hotel-api/1.0/bookings/'.rawurlencode($reference))['booking'] ?? [];
    }

    public function cancel(string $reference, bool $simulate): array
    {
        $flag = $simulate ? 'SIMULATION' : 'CANCELLATION';

        return $this->request('DELETE','/hotel-api/1.0/bookings/'.rawurlencode($reference).'?cancellationFlag='.$flag)['booking'] ?? [];
    }
}
