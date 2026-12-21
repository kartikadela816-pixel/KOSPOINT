
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. Laravel menggunakan file ini untuk
    | menyimpan konfigurasi layanan eksternal.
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
    | Express API KosPoint
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk menghubungkan Laravel dengan backend Express API.
    |
    */

    'express_api' => [
        'base_url' => env('EXPRESS_API_BASE_URL', 'http://localhost:3000'),
        'timeout' => (int) env('EXPRESS_API_TIMEOUT', 15),
    ],

];
