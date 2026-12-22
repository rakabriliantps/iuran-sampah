<?php

return [
    'wilayah' => env('SIPAS_WILAYAH', 'Pengelolaan Retribusi Lingkungan'),

    'payment' => [
        'bank_name' => env('SIPAS_BANK_NAME'),
        'bank_account' => env('SIPAS_BANK_ACCOUNT'),
        'bank_holder' => env('SIPAS_BANK_HOLDER', 'Pengurus Kebersihan SIPAS'),
        'qris_merchant' => env('SIPAS_QRIS_MERCHANT', 'SIPAS — Kas Kebersihan Lingkungan'),
        'qris_nmid' => env('SIPAS_QRIS_NMID'),
        'qris_image' => env('SIPAS_QRIS_IMAGE'),
    ],
];
