<?php

namespace Tests\Feature\AI;

use App\Services\AI\TouristChatService;
use Mockery\MockInterface;
use Tests\TestCase;

class TouristChatTest extends TestCase
{
    public function test_chat_validates_message(): void
    {
        $this->postJson(route('ai.chat.send'), [])->assertUnprocessable()->assertJsonValidationErrors('message');
    }

    public function test_chat_keeps_bounded_session_history(): void
    {
        $this->mock(TouristChatService::class, function (MockInterface $mock) {
            $mock->shouldReceive('reply')->once()->andReturn(['reply' => 'Visit Petra', 'costs' => [], 'estimated_total_jod' => 0, 'remaining_jod' => null, 'map_url' => null]);
        });
        $this->postJson(route('ai.chat.send'), ['message' => 'Plan a trip'])->assertOk()->assertJsonPath('reply', 'Visit Petra');
        $this->assertCount(1, session('tourist_ai_history'));
        $this->deleteJson(route('ai.chat.clear'))->assertOk();
        $this->assertNull(session('tourist_ai_history'));
    }
}
