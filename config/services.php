<?php

return [


    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel'              => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google_maps' => [
        'key' => env('GOOGLE_MAPS_KEY'),
    ],

    'vonage' => [
        'key'    => env('VONAGE_KEY'),
        'secret' => env('VONAGE_SECRET'),
        'number' => env('VONAGE_NUMBER'),
    ],

    'twilio' => [
        'sid'            => env('TWILIO_SID'),
        'token'          => env('TWILIO_TOKEN'),
        'whatsapp_from'  => env('TWILIO_WHATSAPP_FROM'),
    ],

    'mpesa' => [
        'consumer_key'    => env('MPESA_CONSUMER_KEY'),
        'consumer_secret' => env('MPESA_CONSUMER_SECRET'),
        'shortcode'       => env('MPESA_SHORTCODE'),
        'passkey'         => env('MPESA_PASSKEY'),
    ],

    'google' => [
        'client_id'     => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect'      => env('GOOGLE_REDIRECT_URI'),
        'maps_key'      => env('GOOGLE_MAPS_API_KEY'),
    ],

    'whatsapp' => [
        'token'        => env('WHATSAPP_TOKEN'),
        'phone_id'     => env('WHATSAPP_PHONE_ID'),
        'from'         => env('WHATSAPP_FROM'),
        'admin_number' => env('WHATSAPP_ADMIN_NUMBER'),
    ],


    'mail' => [
        'driver'       => env('MAIL_MAILER'),
        'host'         => env('MAIL_HOST'),
        'port'         => env('MAIL_PORT'),
        'username'     => env('MAIL_USERNAME'),
        'password'     => env('MAIL_PASSWORD'),
        'from_address' => env('MAIL_FROM_ADDRESS'),
        'from_name'    => env('MAIL_FROM_NAME'),
    ],

    'admin' => [
        'email' => env('ADMIN_EMAIL'),
    ],

    'mailgun' => [
        'domain'   => env('MAILGUN_DOMAIN'),
        'secret'   => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'api_base' => env('MAILGUN_API_BASE', 'https://api.mailgun.net/v3'),
    ],

    'pesapal' => [
        'env' => env('PESAPAL_ENV', 'sandbox'),
        'consumer_key' => env('PESAPAL_CONSUMER_KEY'),
        'consumer_secret' => env('PESAPAL_CONSUMER_SECRET'),
        'callback_url' => env('PESAPAL_CALLBACK_URL', env('APP_URL') . '/payments/pesapal/callback'),
        'ipn_url' => env('PESAPAL_IPN_URL', env('APP_URL') . '/payments/pesapal/ipn'),
    ],

    'plivo' => [
        'auth_id' => env('PLIVO_AUTH_ID'),
        'auth_token' => env('PLIVO_AUTH_TOKEN'),
        'from' => env('PLIVO_FROM'),
    ],
    

];



