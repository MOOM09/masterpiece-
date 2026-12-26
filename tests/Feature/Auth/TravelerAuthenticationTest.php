<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TravelerAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_tourist_can_log_in_without_admin_access(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
        $this->get('/dashboard')->assertForbidden();
        $this->get('/profile')->assertOk();
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_registration_requires_both_verifications(): void
    {
        $this->post('/register', ['first_name' => 'Test', 'last_name' => 'Traveler', 'email' => 'traveler@example.com', 'phone' => '+962790000001', 'country' => 'JO', 'password' => 'password', 'password_confirmation' => 'password', 'role' => 'admin'])->assertRedirect(route('traveler.verify'));
        $this->assertGuest();
        $this->assertDatabaseHas('users', ['email' => 'traveler@example.com', 'role' => 'user', 'email_verified_at' => null, 'phone_verified_at' => null]);
    }

    public function test_unverified_tourist_cannot_log_in(): void
    {
        $user = User::factory()->unverified()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('traveler.verify'));
        $this->assertGuest();
    }
}
