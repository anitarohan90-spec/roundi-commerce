<?php
// config/services_fallback.php

return [
    'google' => [
        'google_maps_api_key' => env('GOOGLE_MAPS_API_KEY'),
        'google_client_id' => env('GOOGLE_CLIENT_ID'),
        'google_client_secret' => env('GOOGLE_CLIENT_SECRET'),
    ],

    'mpesa' => [
        'mpesa_env' => env('MPESA_ENV', 'sandbox'),
        'mpesa_shortcode' => env('MPESA_SHORTCODE'),
        'mpesa_consumer_key' => env('MPESA_CONSUMER_KEY'),
        'mpesa_consumer_secret' => env('MPESA_CONSUMER_SECRET'),
        'mpesa_passkey' => env('MPESA_PASSKEY'),
    ],

    'pesapal' => [
        'pesapal_env' => env('PESAPAL_ENV', 'sandbox'),
        'pesapal_consumer_key' => env('PESAPAL_CONSUMER_KEY'),
        'pesapal_consumer_secret' => env('PESAPAL_CONSUMER_SECRET'),
        'pesapal_callback_url' => env('PESAPAL_CALLBACK_URL'),
        'pesapal_ipn_url' => env('PESAPAL_IPN_URL'),
    ],

    'twilio' => [
        'twilio_sid' => env('TWILIO_SID'),
        'twilio_token' => env('TWILIO_TOKEN'),
        'twilio_whatsapp_from' => env('TWILIO_WHATSAPP_FROM'),
    ],

    'vonage' => [
        'vonage_key' => env('VONAGE_KEY'),
        'vonage_secret' => env('VONAGE_SECRET'),
        'vonage_from' => env('VONAGE_FROM'),
    ],

    'nexmo' => [
        'nexmo_key' => env('NEXMO_KEY'),
        'nexmo_secret' => env('NEXMO_SECRET'),
        'nexmo_from' => env('NEXMO_FROM'),
    ],

    'plivo' => [
        'plivo_auth_id' => env('PLIVO_AUTH_ID'),
        'plivo_auth_token' => env('PLIVO_AUTH_TOKEN'),
        'plivo_from' => env('PLIVO_FROM'),
    ],


    'whatsapp' => [
        'whatsapp_phone_id' => env('WHATSAPP_PHONE_ID'),
        'whatsapp_admin_number' => env('WHATSAPP_ADMIN_NUMBER'),
        'whatsapp_token' => env('WHATSAPP_TOKEN'),
    ],

    'mail' => [
        'mail_mailer' => env('MAIL_MAILER', 'smtp'),
        'mail_host' => env('MAIL_HOST'),
        'mail_port' => env('MAIL_PORT'),
        'mail_username' => env('MAIL_USERNAME'),
        'mail_password' => env('MAIL_PASSWORD'),
        'mail_from_address' => env('MAIL_FROM_ADDRESS'),
        'mail_from_name' => env('MAIL_FROM_NAME'),
        'admin_email' => env('ADMIN_EMAIL'),
    ],
];
