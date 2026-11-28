<?php

return [
    'qris' => [
        'image' => env('PAYMENT_QRIS_IMAGE'),
        'merchant_name' => env('PAYMENT_QRIS_MERCHANT_NAME', 'Klinik Sehat'),
    ],
    'bank' => [
        'name' => env('PAYMENT_BANK_NAME'),
        'account_number' => env('PAYMENT_BANK_ACCOUNT_NUMBER'),
        'account_name' => env('PAYMENT_BANK_ACCOUNT_NAME'),
    ],
    'placeholder_image' => 'assets/img/qris-placeholder.svg',

    'expiry_hours' => (int) env('PAYMENT_EXPIRY_HOURS', 24),

    'midtrans' => [
        'enabled' => (bool) env('MIDTRANS_ENABLED', false),
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
        'is_sanitized' => true,
        'is_3ds' => true,
    ],
];
