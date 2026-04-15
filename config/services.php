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

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'arthpay' => [
        'base_url' => env('ARTHPAY_BASE_URL', 'https://uat-api.arthpay.com/merchant'),
        'client_id' => env('ARTHPAY_CLIENT_ID'),
        'client_secret' => env('ARTHPAY_CLIENT_SECRET'),
        'webhook_secret' => env('ARTHPAY_WEBHOOK_SECRET'),
    ],
    'qr_size' => env('QR_SIZE', 256),
    'qr_ecc' => env('QR_ECC', 'M'),
    'qr_format' => env('QR_FORMAT', 'png'),
    'qr_error_correction' => env('QR_ERROR_CORRECTION', 'M'),
    'qr_margin' => env('QR_MARGIN', 1),
    'qr_color' => env('QR_COLOR', '#000000'),
    'qr_background' => env('QR_BACKGROUND', '#FFFFFF'),
    'qr_error_correction_level' => env('QR_ERROR_CORRECTION_LEVEL', 'M'),
    'qr_size' => env('QR_SIZE', 256),

];
