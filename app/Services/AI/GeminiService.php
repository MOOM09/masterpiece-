<?php

namespace App\Services\AI;

use Closure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GeminiService
{
    public function __construct(
        private readonly GeminiClient $client,
        private readonly GeminiUsageBudget $budget
    ) {}

    public function generate(
        string $prompt,
        string $systemInstruction = '',
        bool $json = false,
        array $generationConfig = [],
        ?Closure $beforeAttempt = null,
        ?array $image = null
    ): array {
        if (! config('gemini.enabled') || blank(config('gemini.api_key'))) {
            throw new RuntimeException('AI service is unavailable.');
        }

        $models = array_unique(array_filter([
            config('gemini.model'),
            ...config('gemini.fallback_models', []),
        ]));

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [['text' => $prompt]],
                ],
            ],
            'generationConfig' => array_replace([
                'maxOutputTokens' => config('gemini.max_output_tokens'),
            ], $generationConfig),
        ];

        if ($image !== null) {
            $payload['contents'][0]['parts'][] = ['inlineData' => $image];
        }

        if ($systemInstruction !== '') {
            $payload['systemInstruction'] = [
                'parts' => [['text' => $systemInstruction]],
            ];
        }

        if ($json) {
            $payload['generationConfig']['responseMimeType'] = 'application/json';
        }

        foreach ($models as $model) {
            if (! preg_match('/^[a-zA-Z0-9._-]+$/D', $model)) {
                continue;
            }

            if ($beforeAttempt !== null) {
                $beforeAttempt();
            }

            $this->budget->reserve();

            try {
                $response = $this->client->generate($model, $payload);
            } catch (ConnectionException) {
                Log::warning('Gemini connection failed.', [
                    'model' => $model,
                ]);

                continue;
            }

            if ($response->successful()) {
                if ($response->json('promptFeedback.blockReason') || in_array($response->json('candidates.0.finishReason'), ['SAFETY', 'BLOCKLIST', 'PROHIBITED_CONTENT', 'SPII', 'RECITATION'], true)) {
                    throw new RuntimeException('AI response was blocked.');
                }

                $parts = $response->json('candidates.0.content.parts', []);

                $text = collect($parts)
                    ->reject(fn ($part) => $part['thought'] ?? false)
                    ->pluck('text')
                    ->filter()
                    ->implode("\n");

                if (filled($text)) {
                    if ($json && ! is_array(json_decode($text, true))) {
                        continue;
                    }

                    return [
                        'text' => $text,
                        'model' => $model,
                    ];
                }

                continue;
            }

            Log::warning('Gemini request failed.', [
                'model' => $model,
                'status' => $response->status(),
            ]);

            if (! in_array($response->status(), [404, 408, 429, 500, 502, 503, 504], true)) {
                break;
            }
        }

        throw new RuntimeException('AI service is temporarily unavailable.');
    }
}
