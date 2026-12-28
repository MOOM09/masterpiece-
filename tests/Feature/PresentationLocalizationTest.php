<?php

namespace Tests\Feature;

use App\Models\Owner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PresentationLocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_ai_uses_partner_layout(): void
    {
        $user = User::factory()->owner()->create();
        $owner = new Owner(['user_id' => $user->id, 'business_name' => 'Test partner']);
        $owner->forceFill(['approval_status' => 'approved'])->save();

        $this->actingAs($user)->get('/owner/ai-chat')->assertOk()
            ->assertSee('class="partner-sidebar"', false)
            ->assertDontSee('class="siteHeader"', false);
    }
}
