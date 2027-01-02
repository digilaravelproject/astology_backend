<?php

return [

    'canonical_url' => rtrim((string) env('SEO_CANONICAL_URL', 'https://suryapathkundli.com'), '/'),

    'cache_store' => env('SEO_CACHE_STORE', 'seo_failover'),

    'queue' => env('SEO_QUEUE', 'seo'),

    'fallback_locale' => env('SEO_FALLBACK_LOCALE', 'en'),

    'engine' => [
        'driver' => env('ASTROLOGY_ENGINE_DRIVER', 'null'),
    ],

    'astrologyapi' => [
        'user_id' => env('ASTROLOGYAPI_USER_ID', ''),
        'api_key' => env('ASTROLOGYAPI_API_KEY', ''),
        'access_token' => env('ASTROLOGYAPI_ACCESS_TOKEN', ''),
        'base_url' => rtrim((string) env('ASTROLOGYAPI_BASE_URL', 'https://json.astrologyapi.com'), '/'),
    ],

    'prokerala' => [
        'client_id' => env('PROKERALA_CLIENT_ID', ''),
        'client_secret' => env('PROKERALA_CLIENT_SECRET', ''),
        'base_url' => rtrim((string) env('PROKERALA_BASE_URL', 'https://api.prokerala.com'), '/'),
    ],

    'divineapi' => [
        'auth_token' => env('DIVINEAPI_AUTH_TOKEN', ''),
        'api_key' => env('DIVINEAPI_API_KEY', ''),
        'base_url' => rtrim((string) env('DIVINEAPI_BASE_URL', 'https://astroapi-1.divineapi.com'), '/'),
    ],

    'panchangclick' => [
        'api_key' => env('PANCHANG_CLICK_API_KEY', ''),
        'base_url' => rtrim((string) env('PANCHANG_CLICK_BASE_URL', ''), '/'),
        'endpoint_panchang' => env('PANCHANG_CLICK_ENDPOINT_PANCHANG', 'panchang'),
    ],

    'rate_limits' => [
        'calc_per_minute' => (int) env('SEO_CALC_RATE_LIMIT_PER_MINUTE', 30),
        'calc_per_second' => (int) env('SEO_CALC_RATE_LIMIT_PER_SECOND', 10),
    ],

];
