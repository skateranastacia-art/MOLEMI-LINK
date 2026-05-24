<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Africa's Talking Credentials
    |--------------------------------------------------------------------------
    */
    'username' => env('AFRICASTALKING_USERNAME', 'sandbox'),
    'api_key' => env('AFRICASTALKING_API_KEY'),
    'environment' => env('AFRICASTALKING_ENVIRONMENT', 'sandbox'),

    /*
    |--------------------------------------------------------------------------
    | USSD Configuration
    |--------------------------------------------------------------------------
    */
    'ussd' => [
        'service_code' => env('AT_USSD_CODE', '*384*67789#'),
    ],

    /*
    |--------------------------------------------------------------------------
    | SMS Configuration
    |--------------------------------------------------------------------------
    */
    'sms' => [
        'sender_id' => env('AT_SENDER_ID', 'MolemiLink'),
    ],
];

