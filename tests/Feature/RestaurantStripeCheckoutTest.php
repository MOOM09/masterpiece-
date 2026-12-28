<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Governorate;
use App\Models\Owner;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class RestaurantStripeCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function restaurant(): Restaurant
    {
        $owner = Owner::create(['user_id' => User::factory()->owner()->create()->id, 'business_name' => 'Dining partner']);
        $owner->forceFill(['approval_status' => 'approved'])->save();
        $gov = Governorate::create(['name' => ['en' => 'Amman'], 'slug' => 'amman', 'is_active' => true]);
        $restaurant = new Restaurant(['owner_id' => $owner->id, 'governorate_id' => $gov->id, 'name' => ['en' => 'Dining room'], 'is_active' => true]);
        $restaurant->forceFill(['approval_status' => 'approved', 'reservation_price' => 10, 'reservation_capacity' => 2, 'reservation_slots' => ['12:00']])->save();

        return $restaurant;
    }

    public function test_checkout_checks_price_capacity_ownership_and_signed_payment(): void
    {
        config(['services.stripe.secret' => 'sk_test_example', 'services.stripe.webhook_secret' => 'whsec_example']);
        Http::preventStrayRequests();
        $restaurant = $this->restaurant();
        $user = User::factory()->create();
        $input = ['date' => now('Asia/Amman')->addDays(4)->toDateString(), 'slot' => '12:00', 'party_size' => 2, 'price' => 10,
            'checkout_key' => (string) Str::uuid(), 'accept' => '1'];
        $path = route('restaurants.checkout', $restaurant);
        $this->actingAs($user)->get(route('public.catalog-detail', ['kind' => 'restaurant', 'id' => $restaurant->id]))->assertOk()->assertSee('Reserve a table');
        $this->post($path, array_replace($input, ['price' => 1]))->assertStatus(409);
        $this->assertDatabaseCount('bookings', 0);
        Http::fake(['https://api.stripe.com/v1/checkout/sessions' => Http::response([
            'id' => 'cs_test_restaurant', 'livemode' => false, 'status' => 'open', 'url' => 'https://checkout.stripe.com/c/pay/cs_test_restaurant',
        ])]);
        $this->post($path, $input)->assertRedirect('https://checkout.stripe.com/c/pay/cs_test_restaurant');
        $b = Booking::firstOrFail();
        $this->assertSame('pending', $b->status);
        $this->assertSame((int) $restaurant->owner_id, (int) $b->partner_owner_id);
        Http::assertSent(fn (Request $r) => (int) data_get($r->data(), 'line_items.0.price_data.unit_amount') === 2821);
        Http::assertSent(function (Request $r): bool {
            parse_str($r->body(), $form);

            return ($form['allowed_payment_method_types'] ?? null) === ['card']
                && ! array_key_exists('payment_method_types', $form);
        });
        $this->actingAs(User::factory()->create())->post($path, array_replace($input, ['checkout_key' => (string) Str::uuid()]))->assertStatus(409);
        $this->post(route('restaurants.resume', $b))->assertNotFound();
        $s = [
            'id' => 'cs_test_restaurant', 'livemode' => false, 'mode' => 'payment', 'status' => 'complete', 'payment_status' => 'paid',
            'client_reference_id' => (string) $b->id, 'amount_total' => 2821, 'currency' => 'usd', 'payment_intent' => 'pi_restaurant',
            'metadata' => ['booking_id' => (string) $b->id, 'visit_jordan_restaurant_test' => '1'],
        ];
        Http::fake(['https://api.stripe.com/v1/checkout/sessions/*' => Http::response($s)]);
        $this->get(route('restaurants.success', ['session_id' => $s['id']]))->assertNotFound();
        $event = json_encode(['livemode' => false, 'type' => 'checkout.session.completed', 'data' => ['object' => $s]]);
        $time = time();
        $signature = 't='.$time.',v1='.hash_hmac('sha256', $time.'.'.$event, 'whsec_example');
        $this->call('POST', '/api/stripe/webhook', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_STRIPE_SIGNATURE' => 'invalid'], $event)->assertStatus(400);
        $this->assertSame('pending', $b->fresh()->status);
        for ($i = 0; $i < 2; $i++) {
            $this->call('POST', '/api/stripe/webhook', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_STRIPE_SIGNATURE' => $signature], $event)->assertOk();
        }
        $this->assertSame('confirmed', $b->fresh()->status);
        $this->assertDatabaseCount('payments', 1);
        $this->assertDatabaseHas('payments', ['booking_id' => $b->id, 'status' => 'paid']);
        $this->actingAs($user)->get(route('bookings.invoice', $b))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        Http::fake(['https://api.stripe.com/v1/refunds' => Http::response([
            'id' => 're_restaurant', 'livemode' => false, 'status' => 'succeeded', 'amount' => 2821, 'currency' => 'usd', 'payment_intent' => 'pi_restaurant',
        ])]);
        $this->post(route('bookings.cancel', $b), ['accept' => '1'])->assertRedirect();
        $this->assertSame('cancelled', $b->fresh()->status);
        $this->assertDatabaseHas('payments', ['booking_id' => $b->id, 'status' => 'refunded']);
    }

    public function test_owner_reservation_settings_are_private(): void
    {
        $restaurant = $this->restaurant();
        $url = route('owner.restaurant.reservations', $restaurant);
        $data = ['enabled' => '1', 'price' => '12.50', 'capacity' => 30, 'slots' => ['12:00', '18:00']];
        $other = Owner::create(['user_id' => User::factory()->owner()->create()->id, 'business_name' => 'Other']);
        $other->forceFill(['approval_status' => 'approved'])->save();
        $this->actingAs($other->user)->post($url, $data)->assertNotFound();
        $this->actingAs($restaurant->owner->user)->post($url, $data)->assertRedirect();
        $this->assertEquals('12.500', $restaurant->fresh()->reservation_price);
        $this->assertSame(['12:00', '18:00'], $restaurant->fresh()->reservation_slots);
    }
}
