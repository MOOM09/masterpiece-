<?php

namespace Tests\Feature;

use App\Models\Governorate;
use App\Models\Hotel;
use App\Models\Owner;
use App\Models\OwnerWebsite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class WebsiteStripePaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_website_renewal_uses_plan_price_and_grants_access_only_once(): void
    {
        config(['services.stripe.secret' => 'sk_test_example', 'services.stripe.webhook_secret' => 'whsec_example']);
        Http::preventStrayRequests();
        $user = User::factory()->owner()->create();
        $owner = Owner::create(['user_id' => $user->id, 'business_name' => 'Hotel partner']);
        $owner->forceFill(['approval_status' => 'approved'])->save();
        $gov = Governorate::create(['name' => ['en' => 'Amman'], 'slug' => 'amman', 'is_active' => true]);
        $hotel = new Hotel(['name' => ['en' => 'Hotel'], 'owner_id' => $owner->id, 'governorate_id' => $gov->id, 'is_active' => true]);
        $hotel->forceFill(['approval_status' => 'approved'])->save();
        $site = new OwnerWebsite(['owner_id' => $owner->id, 'name' => 'Hotel', 'slug' => 'hotel-test']);
        $site->forceFill(['trial_started_at' => now()->subMonth(), 'trial_ends_at' => now()->addMonthsNoOverflow(2), 'is_active' => true])->save();
        Http::fake(['https://api.stripe.com/v1/checkout/sessions' => Http::response([
            'id' => 'cs_test_website', 'livemode' => false, 'status' => 'open', 'url' => 'https://checkout.stripe.com/c/pay/cs_test_website',
        ])]);
        $this->actingAs($user)->post(route('owner.site-studio.payment'), ['months' => 3, 'checkout_key' => (string) Str::uuid(), 'amount' => 1])
            ->assertRedirect('https://checkout.stripe.com/c/pay/cs_test_website');
        Http::assertSent(fn (Request $r) => (int) data_get($r->data(), 'line_items.0.price_data.unit_amount') === 4000);
        $this->assertNull($site->fresh()->paid_until);
        $p = DB::table('website_checkout_payments')->first();
        $s = ['id' => 'cs_test_website', 'livemode' => false, 'mode' => 'payment', 'status' => 'complete', 'payment_status' => 'paid', 'currency' => 'usd',
            'amount_total' => 4000, 'payment_intent' => 'pi_website', 'client_reference_id' => (string) $p->id,
            'metadata' => ['visit_jordan_website_test' => '1', 'website_payment_id' => (string) $p->id]];
        Http::fake(['https://api.stripe.com/v1/checkout/sessions/*' => Http::response($s)]);
        $url = route('owner.site-studio.payment.success', ['session_id' => $s['id']]);
        $this->get($url)->assertRedirect();
        $expected = $site->trial_ends_at->copy()->addMonthsNoOverflow(3)->toDateTimeString();
        $this->assertSame($expected, $site->fresh()->paid_until->toDateTimeString());
        $this->get($url)->assertRedirect();
        $this->assertSame($expected, $site->fresh()->paid_until->toDateTimeString());
        $this->assertDatabaseHas('website_checkout_payments', ['id' => $p->id, 'status' => 'paid']);
    }
}
