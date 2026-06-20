<?php

return [

    /*
    |--------------------------------------------------------------------------
    | HTU direct donation payment details (shown on alumni donation forms)
    |--------------------------------------------------------------------------
    |
    | These values are displayed to alumni for manual Mobile Money and bank
    | transfers. Configure via environment variables — never hardcode secrets.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Chat messaging
    |--------------------------------------------------------------------------
    */

    'chat' => [
        'edit_window_minutes' => (int) env('AMS_CHAT_EDIT_WINDOW_MINUTES', 15),
        'max_attachment_mb' => (int) env('AMS_CHAT_MAX_ATTACHMENT_MB', 10),
        'max_voice_seconds' => (int) env('AMS_CHAT_MAX_VOICE_SECONDS', 120),
        'poll_interval_ms' => (int) env('AMS_CHAT_POLL_INTERVAL_MS', 2000),
        'allowed_image_mimes' => [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
        ],
        'allowed_file_mimes' => [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'text/plain',
        ],
        'allowed_voice_mimes' => [
            'audio/webm',
            'audio/ogg',
            'audio/mpeg',
            'audio/mp4',
            'audio/wav',
            'video/webm',
        ],
    ],

    'donations' => [
        'mobile_money' => [
            'provider' => env('AMS_MOMO_PROVIDER', 'MTN Mobile Money'),
            'number' => env('AMS_MOMO_NUMBER', '0240000000'),
            'name' => env('AMS_MOMO_ACCOUNT_NAME', 'HTU Alumni Association'),
        ],
        'bank' => [
            'bank_name' => env('AMS_BANK_NAME', 'GCB Bank'),
            'account_name' => env('AMS_BANK_ACCOUNT_NAME', 'HTU Alumni Association'),
            'account_number' => env('AMS_BANK_ACCOUNT_NUMBER', '0000000000'),
            'branch' => env('AMS_BANK_BRANCH', 'Ho Branch'),
        ],
    ],

];
