<?php

return [
    'brand_name' => env('APP_NAME', 'Crystal ऊर्जा'),
    'currency' => env('STORE_CURRENCY', 'INR'),
    'currency_symbol' => env('STORE_CURRENCY_SYMBOL', '₹'),
    'default_customer_password' => env('DEFAULT_CUSTOMER_PASSWORD', 'Divine@123'),
    'whatsapp_number' => env('WHATSAPP_NUMBER', '919575370343'),
    'whatsapp_display' => env('WHATSAPP_DISPLAY', '+91 95753 70343'),
    'admin_mail' => env('ADMIN_MAIL', 'infoharry@nimadtech.in'),
    'consultation_price' => (float) env('CONSULTATION_PRICE', 1100),
    'consultation_duration' => (int) env('CONSULTATION_DURATION', 40),
    'crystal_consultation_price' => (float) env('CRYSTAL_CONSULTATION_PRICE', 250),
    'crystal_consultation_duration' => (int) env('CRYSTAL_CONSULTATION_DURATION', 10),

    'installation' => [
        'secret' => env('INSTALLATION_SECRET', ''),
        'lock_file' => storage_path('app/installed.lock'),
        'default_admin_name' => env('DEFAULT_ADMIN_NAME', 'Divine Super Admin'),
        'default_admin_email' => env('DEFAULT_ADMIN_EMAIL', 'admin@divineastrology.com'),
        'default_admin_password' => env('DEFAULT_ADMIN_PASSWORD', 'Divine@12345'),
    ],
];
