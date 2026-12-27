<?php

namespace Tests\Feature\AI;

use App\Models\Owner;
use App\Models\User;
use App\Services\AI\TouristChatService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Mockery\MockInterface;
use Tests\TestCase;

class ConversationHistoryTest extends TestCase
{
    use RefreshDatabase;

    private function reply(): void
    {
        $this->mock(TouristChatService::class, function (MockInterface $mock) {
            $mock->shouldReceive('reply')->once()->withArgs(fn ($data, $history) => $data['message'] === 'Plan Petra' && $history === [])
                ->andReturn(['reply' => 'Visit Petra', 'costs' => [], 'estimated_total_jod' => 0, 'remaining_jod' => null, 'map_url' => null]);
        });
    }

    public function test_account_can_resume_rename_and_delete_encrypted_conversation(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $id = $this->postJson('/ai-chat/conversations')->assertCreated()->json('id');
        $this->reply();
        $this->postJson('/ai-chat', ['message' => 'Plan Petra', 'conversation_id' => $id])->assertOk();
        $this->getJson('/ai-chat/conversations/'.$id)->assertOk()->assertJsonPath('turns.0.result.reply', 'Visit Petra');
        $this->assertStringNotContainsString('Visit Petra', DB::table('ai_conversations')->where('id', $id)->value('turns'));
        $this->patchJson('/ai-chat/conversations/'.$id, ['title' => 'Weekend'])->assertOk();
        $this->getJson('/ai-chat/conversations')->assertJsonPath('conversations.0.title', 'Weekend');
        $this->flushSession();
        $this->actingAs($user)->getJson('/ai-chat/conversations/'.$id)->assertOk()->assertJsonPath('title', 'Weekend');
        $this->deleteJson('/ai-chat/conversations/'.$id)->assertOk();
        $this->getJson('/ai-chat/conversations/'.$id)->assertNotFound();
    }

    public function test_other_users_cannot_read_modify_delete_or_send_to_a_conversation(): void
    {
        $this->actingAs(User::factory()->create());
        $id = $this->postJson('/ai-chat/conversations')->assertCreated()->json('id');

        $this->actingAs(User::factory()->create());
        $this->getJson('/ai-chat/conversations')->assertJsonCount(0, 'conversations');
        $this->getJson('/ai-chat/conversations/'.$id)->assertNotFound();
        $this->patchJson('/ai-chat/conversations/'.$id, ['title' => 'Stolen'])->assertNotFound();
        $this->deleteJson('/ai-chat/conversations/'.$id)->assertNotFound();
        $this->postJson('/ai-chat', ['message' => 'Private details', 'conversation_id' => $id])->assertNotFound();
    }

    public function test_guest_history_lives_in_session_only(): void
    {
        $id = $this->postJson('/ai-chat/conversations')->assertCreated()->json('id');
        $this->reply();
        $this->postJson('/ai-chat', ['message' => 'Plan Petra', 'conversation_id' => $id])->assertOk();
        $this->getJson('/ai-chat/conversations/'.$id)->assertOk()->assertJsonPath('turns.0.user', 'Plan Petra');
        $this->assertDatabaseCount('ai_conversations', 0);
        $this->flushSession();
        $this->getJson('/ai-chat/conversations/'.$id)->assertNotFound();
    }

    public function test_owner_and_admin_history_use_separate_scopes(): void
    {
        $user = User::factory()->owner()->create();
        $owner = new Owner(['user_id' => $user->id, 'business_name' => 'Test partner']);
        $owner->forceFill(['approval_status' => 'approved'])->save();

        $this->actingAs($user);
        $id = $this->postJson('/owner/ai-chat/conversations')->assertCreated()->json('id');
        $this->getJson('/ai-chat/conversations/'.$id)->assertNotFound();
        $this->getJson('/admin/ai-chat/conversations')->assertForbidden();
        $owner->forceFill(['approval_status' => 'pending'])->save();
        $this->actingAs($user->fresh())->getJson('/owner/ai-chat/conversations/'.$id)->assertForbidden();

        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin', 'is_active' => true])->save();
        $this->actingAs($admin);
        $adminId = $this->postJson('/admin/ai-chat/conversations')->assertCreated()->json('id');
        $this->getJson('/ai-chat/conversations/'.$adminId)->assertNotFound();
        $this->getJson('/owner/ai-chat/conversations')->assertForbidden();
        $this->get('/admin/ai-chat')->assertOk()->assertHeader('X-Frame-Options', 'DENY')->assertHeader('X-Content-Type-Options', 'nosniff');
    }
}
