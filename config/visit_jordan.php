<?php

return [
    'twilio' => [
        'sid' => env('TWILIO_ACCOUNT_SID'),
        'token' => env('TWILIO_AUTH_TOKEN'),
        'from' => env('TWILIO_FROM'),
    ],
    'translation_daily_limit' => env('GEMINI_TRANSLATION_DAILY_LIMIT', 150),
    'translation_daily_chars' => env('GEMINI_TRANSLATION_DAILY_CHARS', 100000),
    'translation_model' => env('GEMINI_TRANSLATION_MODEL', 'gemini-2.5-flash-lite'),
    'gemini_key' => env('GEMINI_API_KEY'),
    'currency_key' => env('EXCHANGE_RATE_API_KEY'),
];
