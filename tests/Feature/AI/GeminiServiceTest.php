<?php

namespace Tests\Feature\AI;

use App\Services\AI\GeminiService;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

class GeminiServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'cache.default' => 'array',
            'gemini.daily_attempt_limit' => 100,
            'gemini.enabled' => true,
            'gemini.api_key' => 'test-key',
            'gemini.model' => 'gemini-3.5-flash-lite',
            'gemini.fallback_models' => [
                'gemini-3.6-flash',
                'gemini-3.1-flash-lite',
            ],
        ]);

        Http::preventStrayRequests();
    }

    private function reply(string $text): array
    {
        return [
            'candidates' => [
                ['content' => ['parts' => [['text' => $text]]]],
            ],
        ];
    }

    public function test_primary_model_succeeds(): void
    {
        Http::fakeSequence()->push($this->reply('OK'));

        $result = app(GeminiService::class)->generate('Hello');

        $this->assertSame('OK', $result['text']);
        $this->assertSame('gemini-3.5-flash-lite', $result['model']);

        Http::assertSentCount(1);
    }

    public function test_fallback_after_rate_limit(): void
    {
        Http::fakeSequence()
            ->push([], 429)
            ->push($this->reply('Fallback OK'));

        $result = app(GeminiService::class)->generate('Hello');

        $this->assertSame('Fallback OK', $result['text']);
        $this->assertSame('gemini-3.6-flash', $result['model']);

        Http::assertSentCount(2);
    }

    public function test_third_model_is_used_when_first_two_fail(): void
    {
        Http::fakeSequence()
            ->push([], 429)
            ->push([], 503)
            ->push($this->reply('Third model'));

        $result = app(GeminiService::class)->generate('Hello');

        $this->assertSame('gemini-3.1-flash-lite', $result['model']);

        Http::assertSentCount(3);
    }

    public function test_authentication_error_stops_fallback(): void
    {
        Http::fakeSequence()->push([], 401);

        try {
            app(GeminiService::class)->generate('Hello');
            $this->fail('Expected AI service failure.');
        } catch (RuntimeException $e) {
            $this->assertSame(
                'AI service is temporarily unavailable.',
                $e->getMessage()
            );
        }

        Http::assertSentCount(1);
    }

    public function test_invalid_json_triggers_fallback(): void
    {
        Http::fakeSequence()
            ->push($this->reply('Invalid JSON'))
            ->push($this->reply('{"answer":"OK"}'));

        $result = app(GeminiService::class)->generate(
            prompt: 'Return JSON',
            json: true
        );

        $this->assertSame(
            ['answer' => 'OK'],
            json_decode($result['text'], true)
        );

        Http::assertSentCount(2);
    }

    public function test_disabled_service_sends_no_requests(): void
    {
        config(['gemini.enabled' => false]);

        Http::fake();

        try {
            app(GeminiService::class)->generate('Hello');
            $this->fail('Expected disabled service failure.');
        } catch (RuntimeException $e) {
            $this->assertSame(
                'AI service is unavailable.',
                $e->getMessage()
            );
        }

        Http::assertNothingSent();
    }

    public function test_each_attempt_is_counted(): void
    {
        Http::fakeSequence()
            ->push([], 429)
            ->push($this->reply('OK'));

        $attempts = 0;

        app(GeminiService::class)->generate(
            prompt: 'Hello',
            beforeAttempt: function () use (&$attempts) {
                $attempts++;
            }
        );

        $this->assertSame(2, $attempts);

        Http::assertSentCount(2);
    }

    public function test_all_models_fail_safely(): void
    {
        Http::fakeSequence()
            ->push([], 429)
            ->push([], 503)
            ->push([], 429);

        try {
            app(GeminiService::class)->generate('Hello');
            $this->fail('Expected AI service failure.');
        } catch (RuntimeException $e) {
            $this->assertSame(
                'AI service is temporarily unavailable.',
                $e->getMessage()
            );
        }

        Http::assertSentCount(3);
    }

    public function test_connection_failure_triggers_fallback(): void
    {
        Http::fake([
            '*gemini-3.5-flash-lite:generateContent' => Http::failedConnection(),
            '*gemini-3.6-flash:generateContent' => Http::response($this->reply('OK')),
        ]);

        $result = app(GeminiService::class)->generate('Hello');

        $this->assertSame('OK', $result['text']);
        $this->assertSame('gemini-3.6-flash', $result['model']);
    }

    public function test_shared_budget_counts_fallback_and_blocks_next_request(): void
    {
        config(['gemini.daily_attempt_limit' => 2]);

        Http::fakeSequence()
            ->push([], 429)
            ->push($this->reply('OK'));

        app(GeminiService::class)->generate('First request');

        try {
            app(GeminiService::class)->generate('Second request');
            $this->fail('Expected daily limit.');
        } catch (RuntimeException $e) {
            $this->assertSame('AI daily usage limit reached.', $e->getMessage());
        }

        Http::assertSentCount(2);
    }

    public function test_safety_block_does_not_trigger_fallback(): void
    {
        Http::fakeSequence()->push(['promptFeedback' => ['blockReason' => 'SAFETY']]);

        try {
            app(GeminiService::class)->generate('Hello');
            $this->fail('Expected blocked response.');
        } catch (RuntimeException $e) {
            $this->assertSame('AI response was blocked.', $e->getMessage());
        }

        Http::assertSentCount(1);
    }
}
