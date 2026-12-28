<?php

namespace App\Http\Controllers;

use App\Services\AI\GuideVoiceService;
use Illuminate\Http\Request;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Contracts\Cache\LockTimeoutException;
use RuntimeException;

class GuideVoiceController extends Controller
{
    public function transcribe(Request $request, GuideVoiceService $voice)
    {
        $data = $request->validate([
            'audio' => 'required|file|max:2048|mimes:webm,ogg,mp4,m4a,wav',
            'guide_locale' => 'required|in:ar,en,fr',
        ]);
        try {
            return response()->json(['question' => $voice->transcribe($request->file('audio'), $data['guide_locale'])])
                ->header('Cache-Control', 'private, no-store');
        } catch (RuntimeException|ConnectionException|LockTimeoutException) {
            return response()->json(['message' => 'Groq transcription unavailable (configuration, quota, or service error).'], 503);
        }
    }

    public function speak(Request $request, GuideVoiceService $voice)
    {
        $data = $request->validate(['token' => 'required|string|max:12000']);
        try {
            return response($voice->speak($data['token'], $request->session()->getId()), 200, [
                'Content-Type' => 'audio/mpeg', 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff',
            ]);
        } catch (RuntimeException|ConnectionException|LockTimeoutException) {
            return response()->json(['message' => 'ElevenLabs unavailable (voice, configuration, quota, or service error).'], 503);
        }
    }
}
