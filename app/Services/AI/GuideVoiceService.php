<?php

namespace App\Services\AI;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GuideVoiceService
{
    private function reserve(string $key, int $amount, int $limit, $expires): void
    {
        Cache::lock($key.':lock', 10)->block(3, function () use ($key, $amount, $limit, $expires) {
            $used = (int) Cache::get($key, 0);
            if ($used + $amount > $limit || ! Cache::put($key, $used + $amount, $expires)) {
                throw new RuntimeException('Voice quota reached.');
            }
        });
    }

    public function transcribe(UploadedFile $audio, string $locale): string
    {
        if (blank(config('guide_voice.groq_key'))) {
            throw new RuntimeException('Groq not configured.');
        }

        $this->reserve('vj-voice:stt:'.now('UTC')->toDateString(), 1, (int) config('guide_voice.daily_recordings'), now('UTC')->addDays(2));
        $extension = match ($audio->getMimeType()) {
            'video/webm', 'audio/webm' => 'webm',
            'audio/ogg', 'application/ogg' => 'ogg',
            'audio/mp4', 'video/mp4', 'audio/x-m4a' => 'm4a',
            'audio/wav', 'audio/x-wav', 'audio/vnd.wave' => 'wav',
            default => throw new RuntimeException('Unsupported audio format.'),
        };
        $response = Http::withToken(config('guide_voice.groq_key'))->connectTimeout(5)->timeout(25)
            ->attach('file', file_get_contents($audio->getRealPath()), 'question.'.$extension)
            ->post('https://api.groq.com/openai/v1/audio/transcriptions', [
                'model' => config('guide_voice.groq_model'), 'language' => $locale, 'response_format' => 'json',
            ]);
        $text = $response->successful() ? $response->json('text') : null;
        if (! is_string($text) || trim($text) === '') {
            throw new RuntimeException('Transcription unavailable.');
        }

        return mb_substr(trim($text), 0, 500);
    }

    public function token(string $text, string $locale, string $session): string
    {
        return Crypt::encryptString(json_encode([
            'text' => mb_substr(trim($text), 0, 800),
            'locale' => $locale, 'session' => hash('sha256', $session), 'expires' => now()->addMinutes(15)->timestamp,
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));
    }

    public function speak(string $token, string $session): string
    {
        try {
            $data = json_decode(Crypt::decryptString($token), true, 512, JSON_THROW_ON_ERROR);
        } catch (\Exception) {
            throw new RuntimeException('Invalid speech token.');
        }
        if (! is_array($data) || ($data['expires'] ?? 0) < now()->timestamp
            || ! hash_equals(hash('sha256', $session), (string) ($data['session'] ?? ''))
            || ! is_string($data['text'] ?? null) || trim($data['text']) === ''
            || ! in_array($data['locale'] ?? null, ['ar', 'en', 'fr'], true)) {
            throw new RuntimeException('Invalid speech token.');
        }
        $voice = config('guide_voice.voice_id');
        if (blank(config('guide_voice.eleven_key')) || ! is_string($voice) || ! preg_match('/^[A-Za-z0-9_-]{1,100}$/D', $voice)) {
            throw new RuntimeException('ElevenLabs not configured.');
        }

        $text = $data['text'];
        $this->reserve('vj-voice:tts:'.now('UTC')->format('Y-m'), mb_strlen($text), (int) config('guide_voice.monthly_characters'), now('UTC')->addMonths(2));
        $response = Http::withHeaders(['xi-api-key' => config('guide_voice.eleven_key'), 'Accept' => 'audio/mpeg'])
            ->connectTimeout(5)->timeout(30)->post('https://api.elevenlabs.io/v1/text-to-speech/'.$voice.'?output_format=mp3_44100_128', [
                'text' => $text, 'model_id' => config('guide_voice.eleven_model'), 'language_code' => $data['locale'],
            ]);
        if (! $response->successful() || ! str_starts_with(strtolower((string) $response->header('Content-Type')), 'audio/') || $response->body() === '') {
            throw new RuntimeException('ElevenLabs speech unavailable.');
        }

        return $response->body();
    }
}
