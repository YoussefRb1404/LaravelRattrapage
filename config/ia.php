<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Configuration de l'API Google Gemini
    |--------------------------------------------------------------------------
    */
    'api_key' => env('GEMINI_API_KEY', ''),
    'model' => env('GEMINI_MODEL', ''),
    'timeout' => (int) env('GEMINI_TIMEOUT', 30),
    'base_url' => 'https://generativelanguage.googleapis.com/v1beta/models',
    'cache_ttl' => (int) env('GEMINI_CACHE_TTL', 3600),
];
