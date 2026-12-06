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

    'turnstile' => [
        'site_key' => env('CLOUDFLARE_TURNSTILE_SITE_KEY'),
        'secret_key' => env('CLOUDFLARE_TURNSTILE_SECRET_KEY'),
        'enabled' => filter_var(
            env('CLOUDFLARE_TURNSTILE_ENABLED', filled(env('CLOUDFLARE_TURNSTILE_SECRET_KEY'))),
            FILTER_VALIDATE_BOOLEAN
        ),
    ],

    'whatsbot' => [
        'enabled' => filter_var(env('WHATSBOT_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'post_url' => env('WHATSBOT_POST_URL'),
        'api_token' => env('WHATSBOT_API_TOKEN'),
        'sender_phone' => env('WHATSBOT_SENDER_PHONE'),
        'otp_template' => env(
            'WHATSBOT_OTP_TEMPLATE',
            'كود التحقق الخاص بك في منظومة صحصح هو: {otp} (صالح لمدة {minutes} دقائق)'
        ),
        'welcome_template' => env(
            'WHATSBOT_WELCOME_TEMPLATE',
            'أهلاً بك يا {name} في منظومة صحصح لإدارة الأعمال! يسعدنا انضمامك إلينا.'
        ),
    ],

];
