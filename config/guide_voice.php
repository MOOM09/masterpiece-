<?php

return [
    'groq_key' => env('GROQ_API_KEY'),
    'groq_model' => env('GROQ_STT_MODEL', 'whisper-large-v3'),
    'eleven_key' => env('ELEVENLABS_API_KEY'),
    'voice_id' => env('ELEVENLABS_VOICE_ID'),
    'eleven_model' => env('ELEVENLABS_MODEL_ID', 'eleven_flash_v2_5'),
    // Conservative application limits, independent of provider billing.
    'daily_recordings' => 30,
    'monthly_characters' => 8000,
];
