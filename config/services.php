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

    'mock_ssb' => [
        'google_form_url' => env('MOCK_SSB_GOOGLE_FORM_URL', 'https://docs.google.com/forms/d/e/1FAIpQLSfD_uR1o28d8Jb9P7S8U9X-t1E5Y9Wq6VwX9N8O7P6Q/viewform?embedded=true'),
    ],

    'gemini' => [
        'api_key' => env('GEMINI_API_KEY', 'AQ.Ab8RN6JjCXbfp3u0mfnbPjOFGHvLml9YhKPjIG240MzpZtVAAw'),
        'model' => env('GEMINI_MODEL', 'gemini-flash-lite-latest'),
    ],

];
