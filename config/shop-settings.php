<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Settings for Each Shop
    |--------------------------------------------------------------------------
    | These values will be seeded for every shop in the system. Placeholders
    | like {shop_name} and {slug} will be replaced dynamically at runtime.
    */

    'defaults' => [

        // General
        'app_name' => '{shop_name}',
        'admin_email' => 'admin@{slug}.com',

        // Google
        'google_maps_api_key' => null,
        'google_client_id' => null,
        'google_client_secret' => null,
        'google_redirect_uri' => null,

        // M-Pesa
        'mpesa_env' => 'sandbox',
        'mpesa_consumer_key' => null,
        'mpesa_consumer_secret' => null,
        'mpesa_shortcode' => null,
        'mpesa_passkey' => null,
        'mpesa_callback_url' => null,

        // Pesapal
        'pesapal_env' => 'sandbox',
        'pesapal_consumer_key' => null,
        'pesapal_consumer_secret' => null,
        'pesapal_callback_url' => null,
        'pesapal_ipn_url' => null,

        // WhatsApp Cloud API
        'whatsapp_phone_id' => null,
        'whatsapp_admin_number' => null,
        'whatsapp_from' => null,
        'whatsapp_token' => null,

        // Twilio
        'twilio_sid' => null,
        'twilio_token' => null,
        'twilio_whatsapp_from' => null,

        // Mail
        'mail_mailer' => 'smtp',
        'mail_host' => null,
        'mail_port' => 587,
        'mail_username' => null,
        'mail_password' => null,
        'mail_reply_to_address' => 'support@{slug}.com',
        'mail_reply_to_name' => '{shop_name}',
        'mail_from_address' => 'noreply@{slug}.com',
        'mail_from_name' => '{shop_name}',
    ],
];
