<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Governorate;
use App\Models\Hotel;
use App\Models\Payment;
use App\Models\User;
use App\Services\HotelbedsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HybridHotelTest extends TestCase
{
    use RefreshDatabase;

    private function configProviders(): void
    {
        config(['services.hotelbeds.key' => 'example-key', 'services.hotelbeds.secret' => 'example-secret',
            'services.hotelbeds.base_url' => 'https://api.test.hotelbeds.com', 'services.stripe.secret' => 'sk_test_example']);
        Http::preventStrayRequests();
    }

    private function externalHotel(): array
    {
        $rate = ['rateKey' => 'demo-rate-key', 'rateType' => 'BOOKABLE', 'rateClass' => 'NOR', 'net' => '202.40',
            'adults' => 2, 'rooms' => 1, 'children' => 0, 'allotment' => 4, 'boardCode' => 'RO', 'boardName' => 'ROOM ONLY'];

        return ['code' => 704182, 'name' => 'Panorama Amman Hotel', 'categoryCode' => '3EST', 'categoryName' => '3 STARS',
            'destinationName' => 'Amman', 'currency' => 'EUR', 'rooms' => [['code' => 'DBL.DX', 'name' => 'Deluxe king', 'rates' => [$rate, $rate]]]];
    }

    public function test_provider_search_deduplicates_rates_and_uses_test_host(): void
    {
        $this->configProviders();
        Http::fake(['https://api.test.hotelbeds.com/hotel-api/1.0/hotels' => Http::response(['hotels' => ['hotels' => [$this->externalHotel()]]])]);
        $input = ['city' => 'amman', 'check_in' => today()->addDays(10)->toDateString(), 'check_out' => today()->addDays(15)->toDateString(), 'adults' => 2];
        $service = app(HotelbedsService::class);
        $hotel = $service->normalize($service->availability($input)[0], $input);
        $this->assertCount(1, $hotel['rates']);
        $this->assertSame('202.40', $hotel['amount']);
        Http::assertSent(fn (Request $r) => $r->hasHeader('Api-key', 'example-key')
            && $r->hasHeader('X-Signature') && $r['occupancies'][0]['adults'] === 2);
    }

    public function test_hybrid_page_prefers_available_local_duplicate(): void
    {
        $this->configProviders();
        $gov = Governorate::create(['name' => ['en' => 'Amman'], 'slug' => 'amman', 'is_active' => true]);
        $hotel = new Hotel(['name' => ['en' => 'Panorama Amman Hotel'], 'governorate_id' => $gov->id, 'is_active' => true]);
        $hotel->forceFill(['approval_status' => 'approved'])->save();
        $hotel->rooms()->create(['name' => 'Local double', 'nightly_price' => 50, 'currency' => 'EUR', 'stock' => 2, 'max_adults' => 2, 'board' => 'ROOM ONLY', 'is_active' => true]);
        Http::fake(['https://api.test.hotelbeds.com/hotel-api/1.0/hotels' => Http::response(['hotels' => ['hotels' => [$this->externalHotel()]]])]);
        $query = http_build_query(['city' => 'amman', 'check_in' => today()->addDays(10)->toDateString(), 'check_out' => today()->addDays(15)->toDateString(), 'adults' => 2]);
        $response = $this->get('/plan/hotels?'.$query)->assertOk()->assertSee('Panorama Amman Hotel');
        $this->assertSame(1, $response->viewData('items')->total());
        $this->assertSame('local', $response->viewData('items')->items()[0]['source']);
        Http::assertSentCount(1);
    }

    public function test_local_room_inventory_checks_overlapping_nights(): void
    {
        $gov = Governorate::create(['name' => ['en' => 'Amman'], 'slug' => 'amman', 'is_active' => true]);
        $hotel = Hotel::create(['name' => ['en' => 'Local hotel'], 'governorate_id' => $gov->id]);
        $room = $hotel->rooms()->create(['name' => 'Double', 'nightly_price' => 50, 'currency' => 'EUR', 'stock' => 1, 'max_adults' => 2]);
        $user = User::factory()->create();
        $from = today()->addDays(10)->toDateString();
        $to = today()->addDays(12)->toDateString();
        $b = new Booking;
        $b->forceFill(['user_id' => $user->id, 'booking_type' => 'hotel', 'booking_source' => 'local', 'hotel_id' => $hotel->id, 'hotel_room_id' => $room->id,
            'total_amount' => 100, 'currency' => 'EUR', 'status' => 'pending', 'starts_at' => $from.' 15:00:00', 'ends_at' => $to.' 12:00:00'])->save();
        $this->assertSame(0, $room->available($from, $to));
        $this->assertSame(1, $room->available($to, today()->addDays(14)->toDateString()));
    }

    public function test_verified_stripe_payment_creates_one_supplier_booking(): void
    {
        $this->configProviders();
        $user = User::factory()->create();
        $b = new Booking;
        $b->forceFill(['user_id' => $user->id, 'booking_type' => 'hotel', 'booking_source' => 'external', 'external_provider' => 'hotelbeds_test',
            'external_item_id' => '704182', 'total_amount' => '202.40', 'currency' => 'EUR', 'status' => 'pending', 'party_size' => 2,
            'booking_details' => ['test_mode' => true, 'hotel_name' => 'Panorama Amman Hotel', 'provider_state' => 'not_started', 'rate_key' => 'demo-rate',
                'guests' => [['name' => 'Demo', 'surname' => 'Traveler'], ['name' => 'Test', 'surname' => 'Guest']]]])->save();
        (new Payment)->forceFill(['booking_id' => $b->id, 'provider' => 'stripe', 'provider_payment_id' => 'cs_test_hotel', 'amount' => '202.40', 'currency' => 'EUR', 'status' => 'pending'])->save();
        Http::fake([
            'https://api.stripe.com/v1/checkout/sessions/cs_test_hotel' => Http::response([
                'id' => 'cs_test_hotel', 'livemode' => false, 'mode' => 'payment', 'status' => 'complete', 'payment_status' => 'paid',
                'client_reference_id' => (string) $b->id, 'amount_total' => 20240, 'currency' => 'eur', 'payment_intent' => 'pi_demo',
                'metadata' => ['booking_id' => (string) $b->id, 'visit_jordan_hotel_test' => '1'],
            ]),
            'https://api.test.hotelbeds.com/hotel-api/1.0/bookings' => Http::response(['booking' => [
                'reference' => '147-TEST', 'status' => 'CONFIRMED', 'totalNet' => '202.40', 'currency' => 'EUR',
            ]]),
        ]);
        $this->actingAs($user)->get('/hotels/payment/success?session_id=cs_test_hotel')->assertRedirect(route('hotels.booking', $b->id));
        $this->get('/hotels/payment/success?session_id=cs_test_hotel')->assertRedirect();
        $this->assertSame('confirmed', $b->fresh()->status);
        $this->assertSame('147-TEST', $b->fresh()->external_booking_reference);
        $this->assertDatabaseHas('payments', ['booking_id' => $b->id, 'status' => 'paid']);
        $this->assertCount(1, Http::recorded(fn (Request $r) => $r->url() === 'https://api.test.hotelbeds.com/hotel-api/1.0/bookings'));
    }

    public function test_owner_application_needs_admin_approval(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/owner/apply', ['business_name' => 'Local demo business'])->assertRedirect();
        $this->assertDatabaseHas('owners', ['user_id' => $user->id, 'approval_status' => 'pending']);
        $this->assertSame('owner', $user->fresh()->role);
        $this->actingAs($user->fresh())->post('/owner/hotels',[])->assertForbidden();
    }
}
