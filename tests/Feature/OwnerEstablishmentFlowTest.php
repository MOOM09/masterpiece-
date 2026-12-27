<?php

namespace Tests\Feature;

use App\Models\Governorate;
use App\Models\OwnerEstablishmentApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerEstablishmentFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_separate_registration_and_admin_approval_provisions_only_the_owners_establishment(): void
    {
        $gov = Governorate::create(['name' => ['en' => 'Amman'], 'slug' => 'amman', 'is_active' => true]);
        $data = [
            'first_name' => 'Partner', 'last_name' => 'Example', 'email' => 'partner-test@example.com',
            'phone' => '+962790123456', 'country' => 'JO', 'password' => 'password123', 'password_confirmation' => 'password123',
            'type' => 'hotel', 'name' => 'Example Hotel', 'governorate_id' => $gov->id,
            'address' => 'Amman', 'description' => 'Hotel details', 'license_reference' => 'TEST-123',
        ];
        $this->post('/owner/register', $data)->assertRedirect(route('traveler.verify'));
        $user = User::where('email', $data['email'])->firstOrFail();
        $this->assertTrue($user->isOwner());
        $this->assertSame('pending', $user->owner->approval_status);
        $application = OwnerEstablishmentApplication::where('owner_id', $user->owner->id)->firstOrFail();
        $this->assertDatabaseMissing('hotels', ['owner_id' => $user->owner->id]);

        $admin = User::factory()->admin()->create();
        $review = route('admin.owner-applications.review', $application);
        $this->actingAs($admin)->post($review, ['status' => 'approved'])->assertStatus(409);
        $user->forceFill(['email_verified_at' => now(), 'phone_verified_at' => now()])->save();
        $this->actingAs($user)->post($review, ['status' => 'approved'])->assertForbidden();
        $this->post('/owner/establishments', $data)->assertForbidden();
        $this->get('/owner/dashboard')->assertOk();
        $this->actingAs($admin)->post($review, ['status' => 'approved'])->assertRedirect();
        $this->assertSame('approved', $user->owner->fresh()->approval_status);
        $this->assertDatabaseHas('hotels', ['owner_id' => $user->owner->id, 'approval_status' => 'approved', 'is_active' => false]);
        $this->post($review, ['status' => 'approved'])->assertStatus(409);
        $this->actingAs($user)->get('/owner/dashboard')->assertOk();
        $this->post('/owner/hotels', [])->assertForbidden();
        $this->post('/owner/establishments', array_replace($data, ['name' => 'Second hotel']))->assertRedirect();
        $this->assertSame(1, $user->owner->hotels()->count());
        $this->assertDatabaseHas('owner_establishment_applications', ['owner_id' => $user->owner->id, 'name' => 'Second hotel', 'status' => 'pending']);
    }

    public function test_login_portals_enforce_roles_on_the_server(): void
    {
        $owner = User::factory()->owner()->create();
        $traveler = User::factory()->create();
        $this->post('/login', ['email' => $owner->email, 'password' => 'password', 'portal' => 'owner'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/owner/login', ['email' => $traveler->email, 'password' => 'password', 'portal' => 'user'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/owner/login', ['email' => $owner->email, 'password' => 'password'])->assertRedirect(route('owner.dashboard'));
        $this->assertAuthenticatedAs($owner);
    }
}
