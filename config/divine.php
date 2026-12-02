<?php

return [
    'brand_name' => env('APP_NAME', 'Divine Astrology'),
    'currency' => env('STORE_CURRENCY', 'INR'),
    'currency_symbol' => env('STORE_CURRENCY_SYMBOL', '₹'),
    'default_customer_password' => env('DEFAULT_CUSTOMER_PASSWORD', 'Divine@123'),
    'whatsapp_number' => env('WHATSAPP_NUMBER', '919575370343'),
    'whatsapp_display' => env('WHATSAPP_DISPLAY', '+91 95753 70343'),

    'installation' => [
        'secret' => env('INSTALLATION_SECRET', ''),
        'lock_file' => storage_path('app/installed.lock'),
        'default_admin_name' => env('DEFAULT_ADMIN_NAME', 'Divine Super Admin'),
        'default_admin_email' => env('DEFAULT_ADMIN_EMAIL', 'admin@divineastrology.com'),
        'default_admin_password' => env('DEFAULT_ADMIN_PASSWORD', 'Divine@12345'),
    ],
];
