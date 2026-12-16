<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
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

    'pusimpel' => [
        'tma_url' => env('PUSIMPEL_TMA_URL', 'https://pusimpel.com/dashboard/dashboard-eksekutif'),
        'tma_sync_enabled' => filter_var(env('PUSIMPEL_TMA_SYNC', true), FILTER_VALIDATE_BOOL),
        'tma_timeout' => (int) env('PUSIMPEL_TMA_TIMEOUT', 5),
    ],

    'deploy' => [
        'github_secret' => env('DEPLOY_WEBHOOK_SECRET'),
        'branch' => env('DEPLOY_WEBHOOK_BRANCH', 'main'),
        'script' => base_path('scripts/cpanel-auto-pull.sh'),
        'log_file' => storage_path('logs/auto-deploy.log'),
    ],

];
