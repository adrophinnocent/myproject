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

    'openai' => [
        'key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Visitor challenges
    |--------------------------------------------------------------------------
    |
    | Optional deployment-level fallbacks. The admin marketing screen stores
    | the same keys in the database and takes precedence, so keys can be
    | rotated without a redeploy. Never commit real secrets to this file.
    |
    */
    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret_key' => env('TURNSTILE_SECRET_KEY'),
    ],

    'recaptcha' => [
        'site_key' => env('RECAPTCHA_SITE_KEY'),
        'secret_key' => env('RECAPTCHA_SECRET_KEY'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Card payments (hosted checkout)
    |--------------------------------------------------------------------------
    |
    | DISABLED BY DEFAULT. No merchant credentials are stored in this repository.
    | Enable only after a verified merchant account and live keys have been
    | provisioned in the production secret manager. The public key is kept here
    | for completeness; hosted checkout itself is created server-side with the
    | secret key, so no card data ever touches this application.
    |
    */
    'payments' => [
        'card_enabled' => env('PAYMENT_CARD_ENABLED', false),
        'provider' => env('PAYMENT_CARD_PROVIDER', 'flutterwave'),

        'flutterwave' => [
            'public_key' => env('FLW_PUBLIC_KEY'),
            'secret_key' => env('FLW_SECRET_KEY'),
            'webhook_secret' => env('FLW_WEBHOOK_SECRET'),
            'api_url' => env('FLW_API_URL', 'https://api.flutterwave.com/v3'),
            'checkout_host' => 'checkout.flutterwave.com',
        ],
    ],

];
