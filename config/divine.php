<?php

return [
    'brand_name' => env('APP_NAME', 'Crystal ऊर्जा'),
    'currency' => env('STORE_CURRENCY', 'INR'),
    'currency_symbol' => env('STORE_CURRENCY_SYMBOL', '₹'),
    'default_customer_password' => env('DEFAULT_CUSTOMER_PASSWORD', 'Divine@123'),
    'whatsapp_number' => env('WHATSAPP_NUMBER', '919315695557'),
    'whatsapp_display' => env('WHATSAPP_DISPLAY', '+91 9315695557'),
    'admin_mail' => env('ADMIN_MAIL', 'vippul.vasudeva@crystalurja.in,ankita.garg@crystalurja.in'),
    'consultation_price' => (float) env('CONSULTATION_PRICE', 1100),
    'consultation_duration' => (int) env('CONSULTATION_DURATION', 40),
    'crystal_consultation_price' => (float) env('CRYSTAL_CONSULTATION_PRICE', 250),
    'crystal_consultation_duration' => (int) env('CRYSTAL_CONSULTATION_DURATION', 10),

    'razorpay' => [
        'enabled' => filter_var(env('RAZORPAY_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'mode' => env('RAZORPAY_MODE', 'demo'), // demo | live
        'key_id' => env('RAZORPAY_KEY_ID', 'rzp_test_CrystalUrjaDemo'),
        'key_secret' => env('RAZORPAY_KEY_SECRET', 'demo_secret_key_for_local_testing'),
        'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET', ''),
    ],

    'delhivery' => [
        'enabled' => filter_var(env('DELHIVERY_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'mode' => env('DELHIVERY_MODE', 'production'), // production | staging
        'api_token' => env('DELHIVERY_API_TOKEN', ''),
        'pickup_location' => env('DELHIVERY_PICKUP_LOCATION', 'Crystal Urja'),
        'origin_pincode' => env('DELHIVERY_ORIGIN_PINCODE', '302001'),
    ],

    'installation' => [
        'secret' => env('INSTALLATION_SECRET', ''),
        'lock_file' => storage_path('app/installed.lock'),
        'default_admin_name' => env('DEFAULT_ADMIN_NAME', 'Divine Super Admin'),
        'default_admin_email' => env('DEFAULT_ADMIN_EMAIL', 'admin@divineastrology.com'),
        'default_admin_password' => env('DEFAULT_ADMIN_PASSWORD', 'Divine@12345'),
    ],
];
