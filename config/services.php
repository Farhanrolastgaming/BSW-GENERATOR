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

    'gemini' => [
        'api_key' => env('GEMINI_API_KEY'),
        'model' => env('GEMINI_MODEL', 'gemini-3.8-flash'),
    ],

    'banana_pro' => [
        'api_key' => env('BANANA_PRO_API_KEY', env('GEMINI_API_KEY')),
        'model' => env('BANANA_PRO_MODEL', 'gemini-3-pro-image'),
    ],

    'openai' => [
        'api_key' => env('OPENAI_API_KEY'),
    ],

    'groq' => [
        'api_key' => env('GROQ_API_KEY'),
    ],

    'google_blogger' => [
        'client_id' => env('GOOGLE_BLOGGER_CLIENT_ID'),
        'client_secret' => env('GOOGLE_BLOGGER_CLIENT_SECRET'),
        'redirect_uri' => env('GOOGLE_BLOGGER_REDIRECT_URI') ?: rtrim((string) env('APP_URL', 'http://localhost:8000'), '/') . '/blogger/callback',
    ],

    'serper' => [
        'api_key' => env('SERPER_API_KEY'),
    ],

    'google_cse' => [
        'api_key' => env('GOOGLE_CSE_API_KEY'),
        'cx' => env('GOOGLE_CSE_CX'),
    ],

];
