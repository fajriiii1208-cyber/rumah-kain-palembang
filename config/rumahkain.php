<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Identitas Brand Rumah Kain Palembang
    |--------------------------------------------------------------------------
    */
    'store_name' => env('RK_STORE_NAME', 'Rumah Kain Palembang'),
    'instagram_handle' => env('RK_INSTAGRAM_HANDLE', '@rumahkain_palembang'),
    'whatsapp_number' => env('RK_WHATSAPP_NUMBER', '6281200000000'),
    'city' => env('RK_CITY', 'Palembang'),
    'currency' => env('RK_CURRENCY', 'IDR'),

    /*
    |--------------------------------------------------------------------------
    | Akun Admin Default (dipakai AdminUserSeeder)
    |--------------------------------------------------------------------------
    */
    'admin_email' => env('RK_ADMIN_EMAIL', 'admin@rumahkainpalembang.test'),
    'admin_password' => env('RK_ADMIN_PASSWORD', 'RumahKain#2026'),

    /*
    |--------------------------------------------------------------------------
    | Estimasi Ongkir (Rupiah bulat)
    |--------------------------------------------------------------------------
    */
    /*
    |--------------------------------------------------------------------------
    | Panel Internal Pengembang (rahasia)
    |--------------------------------------------------------------------------
    | Diisi lewat .env lokal (RK_INTERNAL_SECRET_PATH). Tidak didaftarkan
    | sebagai rute publik dan tidak pernah aktif di luar APP_ENV=local.
    */
    'internal_secret_path' => env('RK_INTERNAL_SECRET_PATH'),

    'shipping' => [
        'palembang' => 15000,
        'sumsel' => 25000,
        'other' => 38000,
    ],
];
