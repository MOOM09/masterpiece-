<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FlightSearchTest extends TestCase
{
    private function input(array $override = []): array
    {
        return array_replace([
            'trip_type' => 'one_way', 'origin' => 'LHR', 'destination' => 'AMM',
            'departure_date' => today()->addDays(10)->toDateString(),
            'adults' => 2, 'cabin_class' => 'economy',
        ], $override);
    }

    private function offer(): array
    {
        return [
            'id' => 'off_test123', 'live_mode' => false,
            'owner' => ['name' => 'Duffel Airways', 'iata_code' => 'ZZ'],
            'total_amount' => '159.40', 'total_currency' => 'USD',
            'expires_at' => now()->addMinutes(30)->toIso8601String(),
            'passengers' => [['id' => 'pas_private'], ['id' => 'pas_private2']],
            'slices' => [],
        ];
    }

    public function test_search_returns_test_offers_and_hides_passenger_ids(): void
    {
        config(['services.duffel.token' => 'duffel_test_example']);
        Http::fake(['https://api.duffel.com/air/offer_requests' => Http::response(['data' => ['offers' => [
            $this->offer(), array_replace($this->offer(), ['live_mode' => true]),
        ]]], 201)]);
        $this->postJson('/api/flights/search', $this->input())
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.total_amount', '159.40')
            ->assertJsonPath('data.0.passenger_count', 2)->assertDontSee('pas_private')->assertDontSee('duffel_test_example');
        Http::assertSent(fn (Request $r) => $r->hasHeader('Duffel-Version', 'v2')
            && $r->hasHeader('Authorization', 'Bearer duffel_test_example')
            && count($r['data']['passengers']) === 2
            && $r['data']['slices'][0]['destination'] === 'AMM');
    }

    public function test_round_trip_reverses_airports(): void
    {
        config(['services.duffel.token' => 'duffel_test_example']);
        Http::fake(['https://api.duffel.com/*' => Http::response(['data' => ['offers' => []]], 201)]);
        $this->postJson('/api/flights/search', $this->input([
            'trip_type' => 'round_trip', 'return_date' => today()->addDays(15)->toDateString(),
        ]))->assertOk();
        Http::assertSent(fn (Request $r) => $r['data']['slices'][1]['origin'] === 'AMM'
            && $r['data']['slices'][1]['destination'] === 'LHR');
    }

    public function test_invalid_destination_and_missing_return_date_are_rejected(): void
    {
        Http::fake();
        $this->postJson('/api/flights/search', $this->input(['destination' => 'DXB', 'trip_type' => 'round_trip']))
            ->assertUnprocessable()->assertJsonValidationErrors(['destination', 'return_date']);
        Http::assertNothingSent();
    }

    public function test_outbound_marka_flights_are_supported(): void
    {
        config(['services.duffel.token' => 'duffel_test_example']);
        Http::fake(['https://api.duffel.com/*' => Http::response(['data' => ['offers' => []]], 201)]);
        $this->postJson('/api/flights/search', $this->input(['direction' => 'outbound', 'origin' => 'ADJ', 'destination' => 'LHR']))->assertOk();
        Http::assertSent(fn (Request $r) => $r['data']['slices'][0]['origin'] === 'ADJ' && $r['data']['slices'][0]['destination'] === 'LHR');
    }

    public function test_live_tokens_are_not_allowed(): void
    {
        config(['services.duffel.token' => 'duffel_live_example']);
        Http::fake();
        $this->postJson('/api/flights/search', $this->input())->assertStatus(503);
        Http::assertNothingSent();
    }

    public function test_offer_details_and_expired_offer(): void
    {
        config(['services.duffel.token' => 'duffel_test_example']);
        Http::fake([
            'https://api.duffel.com/air/offers/off_test123' => Http::response(['data' => $this->offer()]),
            'https://api.duffel.com/air/offers/off_expired' => Http::response([], 404),
        ]);
        $this->getJson('/api/flights/offers/off_test123')->assertOk()->assertJsonPath('data.id', 'off_test123');
        $this->getJson('/api/flights/offers/off_expired')->assertStatus(410);
    }
}
