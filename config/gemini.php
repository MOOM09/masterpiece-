<?php

return [
    'enabled' => env('GEMINI_ENABLED', false),
    'api_key' => env('GEMINI_API_KEY'),
    'model' => env('GEMINI_MODEL', 'gemini-3.5-flash-lite'),

    'fallback_models' => array_values(array_filter(array_map(
        'trim',
        explode(',', env('GEMINI_FALLBACK_MODELS', 'gemini-3.6-flash,gemini-3.1-flash-lite'))
    ))),

    'daily_attempt_limit' => (int) env('GEMINI_DAILY_ATTEMPT_LIMIT', 100),

    'base_url' => 'https://generativelanguage.googleapis.com/v1beta',
    'timeout' => (int) env('GEMINI_TIMEOUT', 15),
    'max_output_tokens' => (int) env('GEMINI_MAX_OUTPUT_TOKENS', 4096),
];
