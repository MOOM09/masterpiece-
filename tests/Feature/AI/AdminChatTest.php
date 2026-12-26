<?php

namespace Tests\Feature\AI;

use App\Http\Controllers\Admin\AdminChatController;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class AdminChatTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();

        $user->forceFill([
            'role' => 'admin',
            'is_active' => true,
        ])->save();

        return $user;
    }

    public function test_admin_routes_are_not_shadowed(): void
    {
        $routes = [
            ['GET', '/admin/ai-chat', 'index'],
            ['GET', '/admin/ai-chat/statistics', 'statistics'],
            ['POST', '/admin/ai-chat', 'send'],
            ['DELETE', '/admin/ai-chat', 'clear'],
        ];

        foreach ($routes as [$method, $uri, $action]) {
            $route = app('router')->getRoutes()->match(
                Request::create($uri, $method)
            );

            $this->assertSame(
                AdminChatController::class.'@'.$action,
                $route->getActionName()
            );
        }
    }

    public function test_admin_can_access_chat_and_statistics(): void
    {
        $admin = $this->admin();

        User::factory()->owner()->create();
        User::factory()->create();

        $this->actingAs($admin)
            ->get('/admin/ai-chat')
            ->assertOk();

        $this->getJson('/admin/ai-chat/statistics')
            ->assertOk()
            ->assertJsonPath('accounts.total', 3)
            ->assertJsonPath('accounts.travelers', 1)
            ->assertJsonPath('accounts.owners', 1)
            ->assertJsonPath('current_month.booking_count', 0)
            ->assertJsonPath('websites.total', 0)
            ->assertJsonPath('websites.ai_generated', 0);
    }

    public function test_regular_user_cannot_access_admin_ai(): void
    {
        $this->actingAs(User::factory()->create());

        $this->getJson('/admin/ai-chat/statistics')
            ->assertForbidden();

        $this->postJson('/admin/ai-chat', [
            'message' => 'Show platform revenue',
        ])->assertForbidden();

        $this->deleteJson('/admin/ai-chat')
            ->assertForbidden();
    }

    public function test_owner_cannot_access_admin_ai(): void
    {
        $this->actingAs(User::factory()->owner()->create());

        $this->getJson('/admin/ai-chat/statistics')
            ->assertForbidden();

        $this->postJson('/admin/ai-chat', [
            'message' => 'Show all owners',
        ])->assertForbidden();
    }

    public function test_disabled_admin_cannot_access_statistics(): void
    {
        $admin = $this->admin();

        $admin->forceFill([
            'is_active' => false,
        ])->save();

        $response = $this->actingAs($admin)
            ->getJson('/admin/ai-chat/statistics');

        $this->assertContains(
            $response->status(),
            [401, 403]
        );
    }

    public function test_admin_message_validation(): void
    {
        $this->actingAs($this->admin())
            ->postJson('/admin/ai-chat', [
                'message' => str_repeat('a', 2001),
            ])
            ->assertUnprocessable();
    }

    public function test_admin_history_is_separate_from_owner_history(): void
    {
        $admin = $this->admin();

        $adminKey = 'admin_ai_history.'.$admin->id;
        $ownerKey = 'owner_ai_history.1';

        $this->actingAs($admin)
            ->withSession([
                $adminKey => [
                    ['user' => 'Hello', 'assistant' => 'Welcome'],
                ],
                $ownerKey => [
                    ['user' => 'Revenue', 'assistant' => 'No revenue'],
                ],
            ])
            ->deleteJson('/admin/ai-chat')
            ->assertOk()
            ->assertSessionMissing($adminKey)
            ->assertSessionHas($ownerKey);
    }
}
