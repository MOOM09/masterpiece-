<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpKernel\Exception\HttpException;

class DuffelService
{
    public function search(array $input): array
    {
        $slices = [[
            'origin' => $input['origin'],
            'destination' => $input['destination'],
            'departure_date' => $input['departure_date'],
        ]];

        if ($input['trip_type'] === 'round_trip') {
            $slices[] = [
                'origin' => $input['destination'],
                'destination' => $input['origin'],
                'departure_date' => $input['return_date'],
            ];
        }

        $data = $this->request('POST', '/air/offer_requests', [
            'data' => [
                'slices' => $slices,
                'passengers' => array_fill(0, (int) $input['adults'], ['type' => 'adult']),
                'cabin_class' => $input['cabin_class'],
            ],
        ]);

        return collect($data['offers'] ?? [])
            ->filter(fn ($offer) => is_array($offer) && ($offer['live_mode'] ?? null) === false)
            ->map(fn ($offer) => $this->summarize($offer))
            ->values()->all();
    }

    public function offer(string $id): array
    {
        $data = $this->request('GET', '/air/offers/'.$id);
        abort_unless(($data['live_mode'] ?? null) === false, 404);

        return $this->summarize($data);
    }

    private function request(string $method, string $path, array $payload = []): array
    {
        $token = config('services.duffel.token');

        // This project only supports simulated bookings and test offers.
        if (! is_string($token) || ! str_starts_with($token, 'duffel_test_')) {
            throw new HttpException(503, 'Flight search is not configured. A Duffel test token is required.');
        }

        try {
            $client = Http::baseUrl('https://api.duffel.com')
                ->withToken($token)
                ->acceptJson()
                ->asJson()
                ->withHeaders(['Duffel-Version' => 'v2'])
                ->connectTimeout(10)
                ->timeout(65);
            $response = $method === 'POST'
                ? $client->post($path, $payload)
                : $client->get($path);
        } catch (ConnectionException $e) {
            throw new HttpException(503, 'Flight service is temporarily unavailable. Please try again.');
        }

        if (! $response->successful()) {
            $this->fail($response, $method);
        }

        $data = $response->json('data');
        if (! is_array($data)) {
            throw new HttpException(502, 'Unexpected response from the flight service.');
        }

        return $data;
    }

    private function fail(Response $response, string $method): never
    {
        if ($method === 'GET' && in_array($response->status(), [404, 410, 422], true)) {
            throw new HttpException(410, 'This offer is no longer available. Please search again.');
        }

        if ($response->status() === 422 || $response->status() === 400) {
            throw new HttpException(422, 'The flight service could not process this search. Check the airport codes and dates.');
        }

        throw new HttpException(503, 'Flight service is temporarily unavailable. Please try again.');
    }

    private function summarize(array $offer): array
    {
        return [
            'id' => $offer['id'],
            'airline' => data_get($offer, 'owner.name', 'Airline'),
            'airline_code' => data_get($offer, 'owner.iata_code'),
            'logo' => data_get($offer, 'owner.logo_symbol_url'),
            'total_amount' => $offer['total_amount'],
            'total_currency' => $offer['total_currency'],
            'expires_at' => $offer['expires_at'],
            'passenger_count' => count($offer['passengers'] ?? []),
            'conditions' => [
                'change_allowed' => data_get($offer, 'conditions.change_before_departure.allowed'),
                'refund_allowed' => data_get($offer, 'conditions.refund_before_departure.allowed'),
            ],
            'slices' => collect($offer['slices'] ?? [])->map(fn ($slice) => [
                'origin' => data_get($slice, 'origin.iata_code'),
                'destination' => data_get($slice, 'destination.iata_code'),
                'duration' => $slice['duration'] ?? null,
                'fare' => $slice['fare_brand_name'] ?? null,
                'segments' => collect($slice['segments'] ?? [])->map(fn ($segment) => [
                    'origin' => data_get($segment, 'origin.iata_code'),
                    'destination' => data_get($segment, 'destination.iata_code'),
                    'origin_timezone' => data_get($segment, 'origin.time_zone'),
                    'destination_timezone' => data_get($segment, 'destination.time_zone'),
                    'departing_at' => $segment['departing_at'] ?? null,
                    'arriving_at' => $segment['arriving_at'] ?? null,
                    'carrier' => data_get($segment, 'marketing_carrier.name'),
                    'flight_number' => trim(data_get($segment, 'marketing_carrier.iata_code', '').' '.($segment['marketing_carrier_flight_number'] ?? '')),
                    'duration' => $segment['duration'] ?? null,
                    'baggage' => data_get($segment, 'passengers.0.baggages', []),
                    'technical_stops' => count($segment['stops'] ?? []),
                ])->values()->all(),
            ])->values()->all(),
        ];
    }
}
