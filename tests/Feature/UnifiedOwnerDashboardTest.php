<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Company;
use App\Models\LocalFlight;
use App\Models\Owner;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use App\Services\PartnerNotifications;
use App\Support\PartnerAccess;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UnifiedOwnerDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function partner(): Owner
    {
        $u = User::factory()->owner()->create();
        $owner = new Owner(['user_id' => $u->id, 'business_name' => 'Demo partner']);
        $owner->forceFill(['approval_status' => 'approved'])->save();

        return $owner;
    }

    private function flight(Owner $o): LocalFlight
    {
        $c = new Company(['name' => ['en' => 'Demo airline'], 'type' => 'airline', 'owner_id' => $o->id, 'is_active' => true]);
        $c->forceFill(['approval_status' => 'approved'])->save();

        return LocalFlight::create(['company_id' => $c->id, 'flight_number' => 'VJ100', 'origin' => 'AMM', 'destination' => 'AQJ', 'starts_at' => now()->subHours(3), 'ends_at' => now()->subHour(), 'capacity' => 10, 'price_per_person' => 100, 'is_active' => true]);
    }

    public function test_workspace_rejects_unowned_facility_and_calendar_is_removed(): void
    {
        $owner = $this->partner();
        $this->actingAs($owner->user)->post('/owner/workspace', ['workspace' => 'hotel:999999'])->assertForbidden();
        $this->get('/owner/calendar')->assertNotFound();
    }

    public function test_commission_and_owner_scoping(): void
    {
        $a = $this->partner();
        $other = $this->partner();
        $f = $this->flight($a);
        $u = User::factory()->create();
        $b = new Booking;
        $b->forceFill(['user_id' => $u->id, 'booking_type' => 'flight', 'booking_source' => 'local', 'local_flight_id' => $f->id, 'starts_at' => $f->starts_at, 'ends_at' => $f->ends_at,
            'party_size' => 1, 'total_amount' => 100, 'currency' => 'JOD', 'status' => 'confirmed', 'booking_details' => ['test_mode' => true]])->save();
        $this->assertSame($a->id, (int) $b->partner_owner_id);
        $this->assertSame(500, (int) $b->commission_bps);
        $p = new Payment;
        $p->forceFill(['booking_id' => $b->id, 'provider' => 'stripe', 'amount' => 100, 'currency' => 'JOD', 'status' => 'paid', 'paid_at' => now(), 'refunded_amount' => 0])->save();
        $this->assertSame(['gross' => 100000, 'refunds' => 0, 'commission' => 5000, 'net' => 95000], PartnerAccess::money(collect([$p]))['JOD']);
        $p->forceFill(['refunded_amount' => 40, 'status' => 'partially_refunded'])->save();
        $this->assertSame(['gross' => 100000, 'refunds' => 40000, 'commission' => 3000, 'net' => 57000], PartnerAccess::money(collect([$p]))['JOD']);
        $p->forceFill(['refunded_amount' => 0, 'status' => 'paid'])->save();
        $this->actingAs($other->user)->post('/owner/bookings/'.$b->id.'/complete')->assertNotFound();
        $this->actingAs($a->user)->post('/owner/bookings/'.$b->id.'/complete')->assertRedirect();
        $this->assertSame('completed', $b->fresh()->status);
        $review = Review::create(['booking_id' => $b->id, 'rating' => 5, 'comment' => 'Great', 'is_active' => true]);
        $this->actingAs($other->user)->post('/owner/reviews/'.$review->id.'/reply', ['reply' => 'No'])->assertNotFound();
        $this->actingAs($a->user)->post('/owner/reviews/'.$review->id.'/reply', ['reply' => 'Thanks'])->assertRedirect();
        $this->assertSame('Thanks', $review->fresh()->owner_reply);
        $this->get('/owner/report')->assertOk()->assertHeader('Content-Type', 'application/pdf')->assertHeader('Content-Disposition', 'attachment; filename="visit-jordan-earnings.pdf"');
    }

    public function test_notification_channel_is_opt_in_and_events_are_deduplicated(): void
    {
        $u = User::factory()->create();
        $this->actingAs($u)->post('/notifications/preferences', ['channel' => 'sms'])->assertRedirect();
        PartnerNotifications::add($u->id, 'sample-event', 'A test notification.');
        PartnerNotifications::add($u->id, 'sample-event', 'A test notification.');
        $this->assertSame(1, DB::table('visit_notifications')->where('user_id', $u->id)->count());
        $this->assertDatabaseHas('visit_notifications', ['user_id' => $u->id, 'channel' => 'sms', 'delivery_status' => 'pending']);
        $this->get('/notifications')->assertOk();
    }

    public function test_approved_owner_can_create_airline_and_unapproved_user_cannot(): void
    {
        $u = User::factory()->create();
        $data = ['name' => 'Demo airline', 'type' => 'airline', 'is_active' => 1];
        $this->actingAs($u)->post('/owner/companies', $data)->assertForbidden();
        $o = $this->partner();
        $this->actingAs($o->user)->post('/owner/companies', $data)->assertRedirect();
        $this->assertDatabaseHas('companies', ['owner_id' => $o->id, 'type' => 'airline', 'approval_status' => 'approved']);
        $this->get('/owner/dashboard')->assertOk();
    }
}
