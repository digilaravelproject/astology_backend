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

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | TURN Server (for WebRTC NAT traversal)
    |--------------------------------------------------------------------------
    | Configure in .env to enable TURN relay for users behind restrictive NATs,
    | firewalls, or on 3G/4G mobile networks.
    |
    | Example (using Coturn or a cloud TURN provider):
    |   TURN_SERVER_URL=turn:your-turn.example.com:3478
    |   TURN_SERVER_USERNAME=your-username
    |   TURN_SERVER_CREDENTIAL=your-credential
    |
    | For production, always use a TURN server with credentials.
    | Google's free STUN only works for simple NAT scenarios.
    |--------------------------------------------------------------------------
    */
    'turn' => [
        'server_url'       => env('TURN_SERVER_URL'),
        'turns_server_url' => env('TURNS_SERVER_URL'),
        'username'         => env('TURN_SERVER_USERNAME'),
        'credential'       => env('TURN_SERVER_CREDENTIAL'),

        'secret'           => env('TURN_SERVER_SECRET'),

        'ttl'              => env('TURN_CREDENTIAL_TTL', 86400),
    ],

    'exotel' => [
        'account_sid'     => env('EXOTEL_ACCOUNT_SID'),
        'api_key'         => env('EXOTEL_API_KEY'),
        'api_token'       => env('EXOTEL_API_TOKEN'),
        'sender_id'       => env('EXOTEL_SENDER_ID'),
        'dlt_entity_id'   => env('EXOTEL_DLT_ENTITY_ID'),
        'dlt_template_id' => env('EXOTEL_DLT_TEMPLATE_ID'),
    ],

    'google_maps' => [
        'api_key' => env('GOOGLE_MAPS_API_KEY', 'AIzaSyD5yjQ3qESYKjD86CkCL4rPR0wQpJ0yyc8'),
    ],

    // Phase 5C: Apple PushKit VoIP (server-side .p8 key only — never commit secrets)
    'apns' => [
        'key_id' => env('APNS_KEY_ID'),
        'team_id' => env('APNS_TEAM_ID'),
        'bundle_id' => env('APNS_BUNDLE_ID', 'com.suryapath.astrologer'),
        'private_key_path' => env('APNS_PRIVATE_KEY_PATH'),
        'production' => filter_var(env('APNS_PRODUCTION', true), FILTER_VALIDATE_BOOL),
    ],

];
