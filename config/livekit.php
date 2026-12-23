<?php

return [
    'server_url' => env('LIVEKIT_SERVER_URL', 'http://localhost:7880'),
    'ws_url' => env('LIVEKIT_WS_URL', 'ws://localhost:7881'),
    'api_key' => env('LIVEKIT_API_KEY', 'devkey'),
    'api_secret' => env('LIVEKIT_API_SECRET', ''),

    // Phase 5B: 1-to-1 SFU call pilot (safe default: disabled)
    'one_to_one_enabled' => filter_var(env('LIVEKIT_1TO1_ENABLED', false), FILTER_VALIDATE_BOOL),
    'one_to_one_pilot_user_ids' => array_values(array_filter(array_map(
        'intval',
        explode(',', (string) env('LIVEKIT_1TO1_PILOT_USER_IDS', ''))
    ))),
    'webhook_url' => env('LIVEKIT_WEBHOOK_URL', ''),
];
