<?php

namespace Tests\Feature;

use App\Http\Controllers\GuideBookingController;
use App\Models\Booking;
use App\Models\Governorate;
use App\Models\Owner;
use App\Models\TourGuide;
use App\Models\User;
use App\Services\StripeTestCheckout;
use Database\Seeders\TourGuideDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class TourGuideWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function guide(bool $approved = true): TourGuide
    {
        $u = User::factory()->owner()->create();
        $o = Owner::create(['user_id' => $u->id, 'business_name' => 'Test guide']);
        $o->forceFill(['approval_status' => 'approved'])->save();
        $gov = Governorate::create(['name' => ['en' => 'Amman'], 'slug' => 'amman', 'is_active' => true]);
        Storage::fake('guide_licenses');
        Storage::disk('guide_licenses')->put('guide-licenses/test.pdf', 'test');
        $g = new TourGuide;
        $g->forceFill(['owner_id' => $o->id, 'first_name' => 'Guide', 'last_name' => 'Example', 'languages' => ['English'],
            'specialties' => ['History'], 'governorate_ids' => [$gov->id], 'hourly_price' => 20, 'daily_price' => 100,
            'images' => ['images/petra.webp'], 'price' => 100, 'price_unit' => 'day', 'max_guests' => 6, 'is_active' => true, 'license_path' => 'guide-licenses/test.pdf',
            'license_reviewed_at' => $approved ? now() : null, 'approval_status' => $approved ? 'approved' : 'pending'])->save();

        return $g;
    }

    private function input(TourGuide $g): array
    {
        return ['starts_at' => now('Asia/Amman')->addDays(7)->format('Y-m-d\TH:i'), 'unit' => 'day',
            'party_size' => 3, 'governorate_id' => $g->governorate_ids[0], 'language' => 'English', 'checkout_key' => (string) Str::uuid(), 'accept' => '1'];
    }

    public function test_license_is_admin_only_and_pending_guide_is_hidden(): void
    {
        $g = $this->guide(false);
        $this->get('/plan/tour-guides/details?id='.$g->id)->assertNotFound();
        $this->actingAs(User::factory()->create())->get('/guide-verification/'.$g->id.'/license')->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get('/guide-verification/'.$g->id.'/license')->assertOk();
        $this->post('/guide-verification/'.$g->id.'/approve', ['decision' => 'approved'])->assertRedirect();
        $this->assertNotNull($g->fresh()->license_reviewed_at);
        $this->get('/plan/tour-guides/details?id='.$g->id)->assertOk()->assertSee('Guide Example');
    }

    public function test_approved_guide_without_photo_is_hidden_and_cannot_receive_requests(): void
    {
        $g = $this->guide();
        $g->forceFill(['images' => []])->save();
        $this->get('/plan/tour-guides/details?id='.$g->id)->assertNotFound();
        $this->actingAs(User::factory()->create())->post('/guides/'.$g->id.'/request', $this->input($g))->assertNotFound();
        $this->assertDatabaseMissing('bookings', ['tour_guide_id' => $g->id]);
    }

    public function test_approval_precedes_payment_and_overlapping_approval_is_rejected(): void
    {
        config(['services.stripe.secret' => 'sk_test_example']);
        Http::fake();
        $g = $this->guide();
        $a = User::factory()->create();
        $b = User::factory()->create();
        $input = $this->input($g);
        $this->actingAs($a)->post('/guides/'.$g->id.'/request', $input)->assertRedirect();
        $first = Booking::where('user_id', $a->id)->firstOrFail();
        $this->assertSame('requested', $first->guide_request_status);
        $this->assertSame('100.000', $first->total_amount);
        $this->post('/my/guides/'.$first->id.'/pay')->assertStatus(409);
        $this->actingAs($b)->post('/guides/'.$g->id.'/request', array_replace($input, ['checkout_key' => (string) Str::uuid()]))->assertRedirect();
        $second = Booking::where('user_id', $b->id)->firstOrFail();
        $this->post('/guide/requests/'.$first->id.'/decision', ['decision' => 'approved'])->assertForbidden();
        $this->actingAs($g->owner->user)->post('/guide/requests/'.$first->id.'/decision', ['decision' => 'approved'])->assertRedirect();
        $this->assertSame('approved', $first->fresh()->guide_request_status);
        $this->post('/guide/requests/'.$second->id.'/decision', ['decision' => 'approved'])->assertStatus(409);
        Http::assertNothingSent();
    }

    public function test_verified_payment_and_full_refund(): void
    {
        config(['services.stripe.secret' => 'sk_test_example']);
        $g = $this->guide();
        $u = User::factory()->create();
        $this->actingAs($u)->post('/guides/'.$g->id.'/request', $this->input($g))->assertRedirect();
        $b = Booking::where('user_id', $u->id)->firstOrFail();
        $this->actingAs($g->owner->user)->post('/guide/requests/'.$b->id.'/decision', ['decision' => 'approved'])->assertRedirect();
        Http::preventStrayRequests();
        Http::fake([
            'https://api.stripe.com/v1/checkout/sessions' => Http::response(['id' => 'cs_test_guide', 'livemode' => false, 'status' => 'open', 'url' => 'https://checkout.stripe.com/c/pay/cs_test_guide']),
            'https://api.stripe.com/v1/refunds' => Http::response(['object' => 'refund', 'id' => 're_demo', 'status' => 'succeeded', 'amount' => 100000, 'currency' => 'jod', 'payment_intent' => 'pi_demo']),
        ]);
        $this->actingAs($u)->post('/my/guides/'.$b->id.'/pay')->assertRedirect('https://checkout.stripe.com/c/pay/cs_test_guide');
        $s = ['id' => 'cs_test_guide', 'livemode' => false, 'mode' => 'payment', 'status' => 'complete', 'payment_status' => 'paid',
            'client_reference_id' => (string) $b->id, 'amount_total' => 100000, 'currency' => 'jod', 'payment_intent' => 'pi_demo', 'metadata' => ['visit_jordan_guide_test' => '1']];
        app(GuideBookingController::class)->reconcile($b->id, $s, app(StripeTestCheckout::class));
        $this->assertSame('confirmed', $b->fresh()->status);
        $this->post('/my/guides/'.$b->id.'/cancel', ['accept' => '1'])->assertRedirect();
        $this->assertSame('cancelled', $b->fresh()->status);
        $this->assertDatabaseHas('payments', ['booking_id' => $b->id, 'status' => 'refunded']);
    }

    public function test_demo_seeder_is_repeatable(): void
    {
        $this->seed(TourGuideDemoSeeder::class);
        $this->seed(TourGuideDemoSeeder::class);
        $this->assertSame(15, TourGuide::whereNotNull('demo_key')->count());
        $this->assertSame(0, TourGuide::whereNotNull('demo_key')->whereNotNull('license_path')->count());
    }
}
