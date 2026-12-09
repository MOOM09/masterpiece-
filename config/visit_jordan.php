<?php
return [
    'twilio' => [
        'sid' => env('TWILIO_ACCOUNT_SID'),
        'token' => env('TWILIO_AUTH_TOKEN'),
        'from' => env('TWILIO_FROM'),
    ],
    'gemini_key' => env('GEMINI_API_KEY'),
    'currency_key' => env('EXCHANGE_RATE_API_KEY'),
];
