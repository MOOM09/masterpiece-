<?php

namespace Tests\Feature\AI;

use App\Models\Booking;
use App\Models\Company;
use App\Models\LocalFlight;
use App\Models\Owner;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerChatTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): Owner
    {
        $user = User::factory()->owner()->create();

        $owner = new Owner([
            'user_id' => $user->id,
            'business_name' => 'Test business',
        ]);

        $owner->forceFill([
            'approval_status' => 'approved',
        ])->save();

        return $owner;
    }

    private function booking(Owner $owner, int $amount, int $refund): void
    {
        $company = new Company([
            'name' => ['en' => 'Test airline'],
            'type' => 'airline',
            'owner_id' => $owner->id,
            'is_active' => true,
        ]);

        $company->forceFill([
            'approval_status' => 'approved',
        ])->save();

        $flight = LocalFlight::create([
            'company_id' => $company->id,
            'flight_number' => 'VJ'.$owner->id,
            'origin' => 'AMM',
            'destination' => 'AQJ',
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDay()->addHour(),
            'capacity' => 10,
            'price_per_person' => $amount,
            'is_active' => true,
        ]);

        $booking = new Booking;

        $booking->forceFill([
            'user_id' => User::factory()->create()->id,
            'booking_type' => 'flight',
            'booking_source' => 'local',
            'local_flight_id' => $flight->id,
            'starts_at' => $flight->starts_at,
            'ends_at' => $flight->ends_at,
            'party_size' => 1,
            'total_amount' => $amount,
            'currency' => 'JOD',
            'status' => 'confirmed',
            'created_at' => now()->subSecond(),
            'booking_details' => ['test_mode' => true],
        ])->save();

        $payment = new Payment;

        $payment->forceFill([
            'booking_id' => $booking->id,
            'provider' => 'stripe',
            'amount' => $amount,
            'currency' => 'JOD',
            'status' => $refund > 0 ? 'partially_refunded' : 'paid',
            'paid_at' => now()->subSecond(),
            'refunded_amount' => $refund,
        ])->save();
    }

    public function test_owner_statistics_are_isolated_and_accurate(): void
    {
        $this->travelTo(now()->startOfMonth()->addDays(10)->addHours(12));

        $first = $this->owner();
        $second = $this->owner();

        $this->booking($first, 100, 40);
        $this->booking($second, 200, 0);

        $this->actingAs($first->user)
            ->getJson('/owner/ai-chat/statistics')
            ->assertOk()
            ->assertJsonPath('current_month.booking_count', 1)
            ->assertJsonPath('current_month.revenue_by_currency.JOD.gross', 100)
            ->assertJsonPath('current_month.revenue_by_currency.JOD.refunds', 40)
            ->assertJsonPath('current_month.revenue_by_currency.JOD.commission', 3)
            ->assertJsonPath('current_month.revenue_by_currency.JOD.net', 57);

        $this->actingAs($second->user)
            ->getJson('/owner/ai-chat/statistics')
            ->assertOk()
            ->assertJsonPath('current_month.booking_count', 1)
            ->assertJsonPath('current_month.revenue_by_currency.JOD.net', 190);
    }

    public function test_regular_user_cannot_access_owner_ai(): void
    {
        $this->actingAs(User::factory()->create());

        $this->getJson('/owner/ai-chat/statistics')
            ->assertForbidden();

        $this->postJson('/owner/ai-chat', [
            'message' => 'Show revenue',
        ])->assertForbidden();

        $this->deleteJson('/owner/ai-chat')
            ->assertForbidden();
    }

    public function test_unapproved_owner_cannot_access_statistics(): void
    {
        $owner = $this->owner();

        $owner->forceFill([
            'approval_status' => 'pending',
        ])->save();

        $this->actingAs($owner->user)
            ->getJson('/owner/ai-chat/statistics')
            ->assertForbidden();
    }

    public function test_message_validation(): void
    {
        $this->actingAs($this->owner()->user)
            ->postJson('/owner/ai-chat', [
                'message' => str_repeat('a', 2001),
            ])
            ->assertUnprocessable();
    }

    public function test_owner_can_clear_conversation(): void
    {
        $owner = $this->owner();
        $key = 'owner_ai_history.'.$owner->id;

        $this->actingAs($owner->user)
            ->withSession([
                $key => [
                    ['user' => 'Hello', 'assistant' => 'Welcome'],
                ],
            ])
            ->deleteJson('/owner/ai-chat')
            ->assertOk()
            ->assertSessionMissing($key);
    }
}
