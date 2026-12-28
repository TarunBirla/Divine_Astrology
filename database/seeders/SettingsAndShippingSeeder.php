<?php

namespace Database\Seeders;

use App\Models\Coupon;
use App\Models\Page;
use App\Models\Setting;
use App\Models\ShippingMethod;
use Illuminate\Database\Seeder;

class SettingsAndShippingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'Crystal ऊर्जा', 'group' => 'general', 'type' => 'string'],
            ['key' => 'announcement_bar', 'value' => 'Complimentary Pan-India Shipping on Orders Above ₹1,499 • Energized & Ethically Sourced Crystals', 'group' => 'general', 'type' => 'string'],
            ['key' => 'support_email', 'value' => 'support@crystalurja.in', 'group' => 'contact', 'type' => 'string'],
            ['key' => 'support_phone', 'value' => '+91 9315695557', 'group' => 'contact', 'type' => 'string'],
            ['key' => 'store_address', 'value' => 'Mohan Garden, Uttam Nagar, 110059, New Delhi', 'group' => 'contact', 'type' => 'string'],
            ['key' => 'currency_code', 'value' => 'INR', 'group' => 'commerce', 'type' => 'string'],
            ['key' => 'currency_symbol', 'value' => '₹', 'group' => 'commerce', 'type' => 'string'],
            ['key' => 'gst_percentage', 'value' => '0', 'group' => 'commerce', 'type' => 'string'],
            ['key' => 'manual_upi_id', 'value' => 'divineastrology@upi', 'group' => 'payment', 'type' => 'string'],
            ['key' => 'manual_bank_details', 'value' => "Account Name: Crystal ऊर्जा\nBank: HDFC Bank\nA/C No: 50200012345678\nIFSC: HDFC0000123", 'group' => 'payment', 'type' => 'text'],
        ];

        foreach ($settings as $item) {
            Setting::updateOrCreate(['key' => $item['key']], $item);
        }

        $shippingMethods = [
            [
                'name' => 'Standard Prepaid Shipping',
                'code' => 'standard',
                'description' => 'Domestic prepaid shipping across India — FREE for orders ₹1,499 and above; flat ₹70 below ₹1,499.',
                'cost' => 70.00,
                'free_above_amount' => 1499.00,
                'estimated_days' => '4–7 business days',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Express Priority Dispatch',
                'code' => 'express',
                'description' => 'Priority air dispatch for urgent gifts and rituals (2–3 business days).',
                'cost' => 199.00,
                'free_above_amount' => null,
                'estimated_days' => '2–3 business days',
                'is_active' => false,
                'sort_order' => 2,
            ],
        ];

        foreach ($shippingMethods as $method) {
            ShippingMethod::updateOrCreate(['code' => $method['code']], $method);
        }

        Coupon::updateOrCreate(
            ['code' => 'DIVINE10'],
            [
                'description' => '10% welcome blessing on orders above ₹999',
                'discount_type' => 'percentage',
                'discount_value' => 10.00,
                'min_order_amount' => 999.00,
                'max_discount_amount' => 500.00,
                'is_active' => true,
            ]
        );

        $pages = [
            ['title' => 'About Us', 'slug' => 'about-us', 'content' => '<p>Crystal ऊर्जा curates ethically sourced crystals, authentic Rudraksha beads, and spiritual accessories rooted in traditional Vedic and crystal wisdom.</p>'],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page + ['is_active' => true]);
        }

        $this->call(PolicyPagesSeeder::class);
    }
}
