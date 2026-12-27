<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'hotelbeds' => [
        'key' => env('HOTELBEDS_API_KEY'),
        'secret' => env('HOTELBEDS_API_SECRET'),
        'base_url' => env('HOTELBEDS_BASE_URL', 'https://api.test.hotelbeds.com'),
    ],

    'stripe' => [
        'secret' => env('STRIPE_SECRET_KEY', env('STRIPE_SECRET')),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
        'local_flight_webhook_secret' => env('STRIPE_LOCAL_FLIGHT_WEBHOOK_SECRET', env('STRIPE_WEBHOOK_SECRET')),
        'guide_webhook_secret' => env('STRIPE_GUIDE_WEBHOOK_SECRET', env('STRIPE_WEBHOOK_SECRET')),
        'program_webhook_secret' => env('STRIPE_PROGRAM_WEBHOOK_SECRET', env('STRIPE_WEBHOOK_SECRET')),
        'restaurant_webhook_secret' => env('STRIPE_RESTAURANT_WEBHOOK_SECRET', env('STRIPE_WEBHOOK_SECRET')),
        'hotel_webhook_secret' => env('STRIPE_HOTEL_WEBHOOK_SECRET', env('STRIPE_WEBHOOK_SECRET')),
    ],

    'duffel' => [
        'token' => env('DUFFEL_API_TOKEN'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
