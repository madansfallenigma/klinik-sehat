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
];
