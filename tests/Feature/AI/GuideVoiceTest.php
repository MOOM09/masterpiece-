<?php

namespace Tests\Feature\AI;

use App\Services\AI\GuideVoiceService;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

class GuideVoiceTest extends TestCase
{
    public function test_voice_uses_selected_voice_and_rejects_over_budget_requests(): void
    {
        config([
            'cache.default' => 'array',
            'guide_voice.eleven_key' => 'test-key',
            'guide_voice.voice_id' => 'test-voice',
            'guide_voice.eleven_model' => 'eleven_flash_v2_5',
            'guide_voice.monthly_characters' => 5,
        ]);
        Http::preventStrayRequests();
        Http::fake(['https://api.elevenlabs.io/v1/text-to-speech/*' => Http::response('fake-audio', 200, ['Content-Type' => 'audio/mpeg'])]);
        $service = app(GuideVoiceService::class);
        $token = $service->token('مرحبا', 'ar', 'session-one');
        $this->assertSame('fake-audio', $service->speak($token, 'session-one'));
        Http::assertSent(fn ($request) => $request->hasHeader('xi-api-key', 'test-key') && $request['language_code'] === 'ar' && $request['text'] === 'مرحبا');
        try {
            $service->speak($token, 'session-one');
            $this->fail('Expected local quota to prevent another request.');
        } catch (RuntimeException) {
            Http::assertSentCount(1);
        }
    }

    public function test_speech_token_cannot_be_used_by_another_session(): void
    {
        Http::fake();
        $service = app(GuideVoiceService::class);
        try {
            $service->speak($service->token('Petra', 'en', 'first'), 'second');
            $this->fail('Expected session mismatch.');
        } catch (RuntimeException) {
            Http::assertNothingSent();
        }
    }

    public function test_voice_routes_validate_input(): void
    {
        $this->postJson(route('public.landmark.transcribe'), [])->assertUnprocessable()->assertJsonValidationErrors(['audio', 'guide_locale']);
        $this->postJson(route('public.landmark.speak'), [])->assertUnprocessable()->assertJsonValidationErrors('token');
    }
}
