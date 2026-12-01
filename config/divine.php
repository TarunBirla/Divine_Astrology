<?php

return [
    'brand_name' => env('APP_NAME', 'Divine Astrology'),
    'currency' => env('STORE_CURRENCY', 'INR'),
    'currency_symbol' => env('STORE_CURRENCY_SYMBOL', '₹'),

    'installation' => [
        'secret' => env('INSTALLATION_SECRET', ''),
        'lock_file' => storage_path('app/installed.lock'),
        'default_admin_name' => env('DEFAULT_ADMIN_NAME', 'Divine Super Admin'),
        'default_admin_email' => env('DEFAULT_ADMIN_EMAIL', 'admin@divineastrology.com'),
        'default_admin_password' => env('DEFAULT_ADMIN_PASSWORD', 'Divine@12345'),
    ],
];
