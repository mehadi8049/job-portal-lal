<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Stripe, Mailgun, SparkPost and others. This file provides a sane
    | default location for this type of information, allowing packages
    | to have a conventional place to find your various credentials.
    |
     */

    'mailgun'   => [
        'domain'   => env('MAILGUN_DOMAIN'),
        'secret'   => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'ses'       => [
        'key'    => env('SES_KEY'),
        'secret' => env('SES_SECRET'),
        'region' => env('SES_REGION', 'us-east-1'),
    ],

    'sparkpost' => [
        'secret' => env('SPARKPOST_SECRET'),
    ],


    'mandrill'  => [
        'secret' => env('MANDRILL_SECRET'),
    ],
    'stripe'    => [
        'model'   => Modules\User\Entities\User::class,
        'key'     => env('STRIPE_KEY'),
        'secret'  => env('STRIPE_SECRET'),
        'webhook' => [
            'secret'    => env('STRIPE_WEBHOOK_SECRET'),
            'tolerance' => env('STRIPE_WEBHOOK_TOLERANCE', 300),
        ],
    ],
    'facebook'  => [
        'client_id'     => env('FACEBOOK_CLIENT_ID'),
        'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
        'redirect'      => '/login/facebook/callback',
    ],
    'google'    => [
        'client_id'     => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect'      => '/login/google/callback',
    ],
    'sms'       => [
        'enabled'     => env('SMS_ENABLED', false),
        'otp_enabled' => env('SMS_OTP_ENABLED', false),
        'provider'    => env('SMS_PROVIDER', 'ismsbd'),
        'ismsbd'      => [
            'api_url'          => env('ISMSBD_API_URL'),
            'api_key'          => env('ISMSBD_API_KEY'),
            'sender_id'        => env('ISMSBD_SENDER_ID'),
            'method'           => env('ISMSBD_METHOD', 'POST'),
            'post_format'      => env('ISMSBD_POST_FORMAT', 'json'),
            'auth_mode'        => env('ISMSBD_AUTH_MODE', 'param'),
            'key_param'        => env('ISMSBD_KEY_PARAM', 'api_key'),
            'sender_param'     => env('ISMSBD_SENDER_PARAM', 'senderid'),
            'recipient_param'  => env('ISMSBD_RECIPIENT_PARAM', 'numbers'),
            'message_param'    => env('ISMSBD_MESSAGE_PARAM', 'msg'),
            'recipient_format' => env('ISMSBD_RECIPIENT_FORMAT', '880'),
        ],
    ],

];
