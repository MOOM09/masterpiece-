<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FlightCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function offer(): array
    {
        return [
            'id' => 'off_checkout123', 'live_mode' => false,
            'owner' => ['name' => 'Duffel Airways', 'iata_code' => 'ZZ'],
            'total_amount' => '159.40', 'total_currency' => 'USD',
            'expires_at' => now()->addMinutes(30)->toIso8601String(),
            'passengers' => [['id' => 'pas_test']],
            'slices' => [['origin' => ['iata_code' => 'LHR'], 'destination' => ['iata_code' => 'AMM'], 'segments' => []]],
        ];
    }

    private function input(): array
    {
        return [
            'offer_id' => 'off_checkout123', 'checkout_key' => '12345678-1234-4234-8234-123456789012',
            'amount' => '159.40', 'currency' => 'USD',
            'passengers' => [['given_name' => 'Demo', 'family_name' => 'Traveler']],
        ];
    }

    private function configureProviders(): void
    {
        config(['services.duffel.token' => 'duffel_test_example', 'services.stripe.secret' => 'sk_test_example']);
        Http::preventStrayRequests();
    }

    public function test_checkout_uses_provider_price_and_confirms_only_verified_test_payment(): void
    {
        $this->configureProviders();
        $user = User::factory()->create();
        Http::fake([
            'https://api.duffel.com/air/offers/*' => Http::response(['data' => $this->offer()]),
            'https://api.stripe.com/v1/checkout/sessions' => Http::response([
                'id' => 'cs_test_example', 'livemode' => false, 'url' => 'https://checkout.stripe.com/c/pay/cs_test_example',
            ]),
        ]);
        $this->actingAs($user)->postJson('/flights/checkout', $this->input())->assertOk()
            ->assertJsonPath('data.checkout_url', 'https://checkout.stripe.com/c/pay/cs_test_example');
        $booking = Booking::where('user_id', $user->id)->firstOrFail();
        $this->assertSame('pending', $booking->status);
        $this->assertDatabaseHas('payments', ['booking_id' => $booking->id, 'status' => 'pending']);
        Http::assertSent(fn (Request $r) => $r->url() === 'https://api.stripe.com/v1/checkout/sessions'
            && (int) data_get($r->data(), 'line_items.0.price_data.unit_amount') === 15940);

        $session = [
            'id' => 'cs_test_example', 'livemode' => false, 'mode' => 'payment',
            'client_reference_id' => (string) $booking->id,
            'metadata' => ['booking_id' => (string) $booking->id, 'visit_jordan_test' => '1'],
            'amount_total' => 15940, 'currency' => 'usd', 'status' => 'open', 'payment_status' => 'unpaid',
        ];
        Http::fake(['https://api.stripe.com/v1/checkout/sessions/*' => Http::response($session)]);
        $this->get('/flights/payment/success?session_id=cs_test_example')->assertOk();
        $this->assertSame('pending', $booking->fresh()->status);
    }

    public function test_paid_session_is_verified_and_reconciled_idempotently(): void
    {
        $this->configureProviders();
        $user = User::factory()->create();
        $booking = new Booking;
        $booking->forceFill(['user_id' => $user->id, 'booking_type' => 'flight', 'booking_source' => 'local',
            'external_provider' => 'duffel_test_simulation', 'external_item_id' => 'off_checkout123',
            'party_size' => 1, 'total_amount' => '159.40', 'currency' => 'USD', 'status' => 'pending'])->save();
        (new Payment)->forceFill(['booking_id' => $booking->id, 'provider' => 'stripe',
            'provider_payment_id' => 'cs_test_example', 'amount' => '159.40', 'currency' => 'USD', 'status' => 'pending'])->save();
        Http::fake(['https://api.stripe.com/v1/checkout/sessions/*' => Http::response([
            'id' => 'cs_test_example', 'livemode' => false, 'mode' => 'payment',
            'client_reference_id' => (string) $booking->id,
            'metadata' => ['booking_id' => (string) $booking->id, 'visit_jordan_test' => '1'],
            'amount_total' => 15940, 'currency' => 'usd', 'status' => 'complete', 'payment_status' => 'paid',
        ])]);
        $this->actingAs(User::factory()->create())->get('/flights/payment/success?session_id=cs_test_example')->assertNotFound();
        $this->actingAs($user)->get('/flights/payment/success?session_id=cs_test_example')->assertOk()->assertSee('Simulated booking confirmed');
        $this->get('/flights/payment/success?session_id=cs_test_example')->assertOk();
        $this->assertSame('confirmed', $booking->fresh()->status);
        $this->assertDatabaseHas('payments', ['booking_id' => $booking->id, 'status' => 'paid']);
        $this->assertDatabaseCount('payments', 1);
    }

    public function test_checkout_rejects_tampered_price(): void
    {
        $this->configureProviders();
        Http::fake(['https://api.duffel.com/air/offers/*' => Http::response(['data' => $this->offer()])]);
        $this->actingAs(User::factory()->create())->postJson('/flights/checkout', array_replace($this->input(), ['amount' => '1.00']))->assertStatus(409);
        $this->assertDatabaseCount('bookings', 0);
        Http::assertSentCount(1);
    }
}
