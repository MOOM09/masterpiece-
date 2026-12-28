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

    public function test_budget_inference_requires_explicit_jod_budget(): void
    {
        $this->assertSame(500.0, TouristChatService::messageBudget('My budget is 500 JOD'));
        $this->assertSame(250.0, TouristChatService::messageBudget('ميزانيتي ٢٥٠ دينار'));
        $this->assertSame(120.5, TouristChatService::messageBudget('budget de 120,50 JOD'));
        $this->assertNull(TouristChatService::messageBudget('Hotel costs 500 JOD'));
        $this->assertNull(TouristChatService::messageBudget('budget 500 USD'));
        $this->assertNull(TouristChatService::messageBudget('budget 1000001 JOD'));
    }

}
