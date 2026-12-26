<?php

namespace App\Services\AI;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class GeminiClient
{
    public function generate(string $model, array $payload): Response
    {
        return Http::acceptJson()
            ->asJson()
            ->withHeaders([
                'x-goog-api-key' => config('gemini.api_key'),
            ])
            ->connectTimeout(5)
            ->timeout(config('gemini.timeout'))
            ->post(
                config('gemini.base_url').'/models/'.$model.':generateContent',
                $payload
            );
    }
}
