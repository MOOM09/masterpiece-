<?php

namespace Tests\Feature;

use App\Http\Controllers\ProgramBookingController;
use App\Models\Booking;
use App\Models\Company;
use App\Models\Payment;
use App\Models\TourismProgram;
use App\Models\User;
use App\Services\StripeTestCheckout;
use Database\Seeders\TourismProgramDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TourismProgramsTest extends TestCase
{
    use RefreshDatabase;

    private function program(): TourismProgram
    {
        $c = new Company(['name' => ['en' => 'Demo operator'], 'type' => 'tourism', 'is_active' => true]);
        $c->forceFill(['approval_status' => 'approved'])->save();
        $p = new TourismProgram;
        $p->forceFill(['company_id' => $c->id, 'name' => ['en' => 'Amman day trip'], 'description' => ['en' => 'Demo'],
            'duration_days' => 1, 'capacity' => 3, 'price_per_person' => 20, 'destinations' => ['amman'], 'inclusions' => ['transport'],
            'approval_status' => 'approved', 'is_active' => true])->save();
        $p->activities()->create(['day_number' => 1, 'activity_order' => 1, 'destination' => 'amman', 'name' => ['en' => 'Citadel']]);
        $p->departures()->create(['starts_at' => now()->addDays(7), 'ends_at' => now()->addDays(7)->addHours(8),
            'capacity' => 3, 'price_per_person' => 20, 'is_active' => true]);

        return $p;
    }

    private function pending(TourismProgram $p, User $user): Booking
    {
        $dep = $p->departures()->first();
        $b = new Booking;
        $b->forceFill(['user_id' => $user->id, 'booking_type' => 'tourism_program', 'booking_source' => 'local',
            'tourism_program_id' => $p->id, 'program_departure_id' => $dep->id, 'starts_at' => $dep->starts_at, 'ends_at' => $dep->ends_at,
            'party_size' => 2, 'currency' => 'JOD', 'total_amount' => 40, 'status' => 'pending',
            'booking_details' => ['test_mode' => true, 'refund_state' => null]])->save();
        (new Payment)->forceFill(['booking_id' => $b->id, 'provider' => 'stripe', 'provider_payment_id' => 'cs_test_program',
            'amount' => 40, 'currency' => 'JOD', 'status' => 'pending'])->save();

        return $b;
    }

    public function test_demo_seeder_creates_thirty_programs_and_is_repeatable(): void
    {
        $this->seed(TourismProgramDemoSeeder::class);
        $this->seed(TourismProgramDemoSeeder::class);
        $this->assertSame(30, TourismProgram::whereNotNull('demo_key')->count());
        $this->assertDatabaseCount('program_departures', 90);
    }

    public function test_public_catalog_and_seat_inventory(): void
    {
        $p = $this->program();
        $this->get('/plan/tourism-programs')->assertOk()->assertSee('Amman day trip');
        $this->get('/programs/'.$p->id)->assertOk()->assertSee('Citadel');
        $this->pending($p, User::factory()->create());
        $this->assertSame(1, $p->departures()->first()->remaining());
        $p->forceFill(['approval_status' => 'pending'])->save();
        $this->get('/programs/'.$p->id)->assertNotFound();
    }

    public function test_verified_payment_confirms_once_and_full_refund_releases_seats(): void
    {
        config(['services.stripe.secret' => 'sk_test_example']);
        $p = $this->program();
        $user = User::factory()->create();
        $b = $this->pending($p, $user);
        $stripe = app(StripeTestCheckout::class);
        $ctrl = app(ProgramBookingController::class);
        $s = ['id' => 'cs_test_program', 'livemode' => false, 'mode' => 'payment', 'status' => 'complete', 'payment_status' => 'paid',
            'client_reference_id' => (string) $b->id, 'amount_total' => 40000, 'currency' => 'jod', 'payment_intent' => 'pi_demo',
            'metadata' => ['visit_jordan_program_test' => '1', 'booking_id' => (string) $b->id]];
        $ctrl->reconcile($b->id, $s, $stripe);
        $ctrl->reconcile($b->id, $s, $stripe);
        $this->assertSame('confirmed', $b->fresh()->status);
        Http::preventStrayRequests();
        Http::fake(['https://api.stripe.com/v1/refunds' => Http::response(['object' => 'refund', 'id' => 're_demo', 'status' => 'succeeded',
            'amount' => 40000, 'currency' => 'jod', 'payment_intent' => 'pi_demo'])]);
        $this->actingAs($user)->post('/my/programs/'.$b->id.'/cancel', ['accept' => '1'])->assertRedirect();
        $this->assertSame('cancelled', $b->fresh()->status);
        $this->assertDatabaseHas('payments', ['booking_id' => $b->id, 'status' => 'refunded']);
        $this->assertSame(3, $p->departures()->first()->remaining());
        Http::assertSentCount(1);
    }

    public function test_refund_within_48_hours_is_refused(): void
    {
        config(['services.stripe.secret' => 'sk_test_example']);
        $p = $this->program();
        $user = User::factory()->create();
        $b = $this->pending($p, $user);
        $b->forceFill(['starts_at' => now()->addHours(24), 'status' => 'confirmed'])->save();
        $this->actingAs($user)->post('/my/programs/'.$b->id.'/cancel', ['accept' => '1'])->assertStatus(409);
    }

    public function test_unapproved_owner_cannot_access_program_manager(): void
    {
        $this->actingAs(User::factory()->owner()->create())->get('/manage/programs')->assertForbidden();
    }
}
