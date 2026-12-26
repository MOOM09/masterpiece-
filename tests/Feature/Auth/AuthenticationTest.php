<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
    }

    public function test_admin_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->admin()->create();

        $response = $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->admin()->create();

        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->admin()->create();

        $response = $this->actingAs($user)->post('/admin/logout');

        $this->assertGuest();
        $response->assertRedirect(route('admin.login'));
    }

    public function test_guest_admin_urls_redirect_to_the_admin_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
        $this->get('/dashboard')->assertRedirect(route('admin.login'));
        $this->get('/admin/sign-in')->assertRedirect(route('admin.login'));
        $this->get('/admin/login')->assertOk();
        $this->get('/login')->assertOk();
    }

    public function test_traveler_cannot_use_admin_login(): void
    {
        $user = User::factory()->create();
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_cannot_use_traveler_login(): void
    {
        $user = User::factory()->admin()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_inactive_or_unverified_admin_cannot_log_in(): void
    {
        foreach ([User::factory()->admin()->inactive()->create(), User::factory()->admin()->unverified()->create()] as $user) {
            $this->post('/admin/login', ['email' => $user->email, 'password' => 'password'])
                ->assertSessionHasErrors('email');
            $this->assertGuest();
        }
    }

    public function test_traveler_cannot_access_admin_dashboard_or_logout_route(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/admin/dashboard')->assertForbidden();
        $this->post('/admin/logout')->assertForbidden();
    }

    public function test_admin_cannot_use_traveler_profile_or_logout_route(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $this->get('/profile')->assertForbidden();
        $this->post('/logout')->assertForbidden();
    }
}
