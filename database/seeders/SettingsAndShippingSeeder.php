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
            ['key' => 'site_name', 'value' => 'Divine Astrology', 'group' => 'general', 'type' => 'string'],
            ['key' => 'announcement_bar', 'value' => 'Complimentary Pan-India Shipping on Orders Above ₹1,499 • Energized & Ethically Sourced Crystals', 'group' => 'general', 'type' => 'string'],
            ['key' => 'support_email', 'value' => 'care@divineastrology.com', 'group' => 'contact', 'type' => 'string'],
            ['key' => 'support_phone', 'value' => '+91 98765 43210', 'group' => 'contact', 'type' => 'string'],
            ['key' => 'store_address', 'value' => 'Jaipur & Mumbai, India', 'group' => 'contact', 'type' => 'string'],
            ['key' => 'currency_code', 'value' => 'INR', 'group' => 'commerce', 'type' => 'string'],
            ['key' => 'currency_symbol', 'value' => '₹', 'group' => 'commerce', 'type' => 'string'],
            ['key' => 'gst_percentage', 'value' => '0', 'group' => 'commerce', 'type' => 'string'],
            ['key' => 'manual_upi_id', 'value' => 'divineastrology@upi', 'group' => 'payment', 'type' => 'string'],
            ['key' => 'manual_bank_details', 'value' => "Account Name: Divine Astrology\nBank: HDFC Bank\nA/C No: 50200012345678\nIFSC: HDFC0000123", 'group' => 'payment', 'type' => 'text'],
        ];

        foreach ($settings as $item) {
            Setting::updateOrCreate(['key' => $item['key']], $item);
        }

        $shippingMethods = [
            [
                'name' => 'Standard Spiritual Delivery',
                'code' => 'standard',
                'description' => 'Tracked surface & air courier across India (4–7 business days). Free above ₹1,499.',
                'cost' => 99.00,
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
                'is_active' => true,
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
            ['title' => 'About Us', 'slug' => 'about-us', 'content' => '<p>Divine Astrology curates ethically sourced crystals, authentic Rudraksha beads, and spiritual accessories rooted in traditional Vedic and crystal wisdom.</p>'],
            ['title' => 'Frequently Asked Questions', 'slug' => 'faq', 'content' => '<p>All crystals and Rudraksha pieces are natural, quality-inspected, and carefully packaged prior to dispatch.</p>'],
            ['title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'content' => '<p>We respect your privacy and protect your personal order and address information.</p>'],
            ['title' => 'Terms and Conditions', 'slug' => 'terms-and-conditions', 'content' => '<p>By placing an order on Divine Astrology, you agree to our transparent terms of service and traditional spiritual product disclaimers.</p>'],
            ['title' => 'Shipping Policy', 'slug' => 'shipping-policy', 'content' => '<p>Orders are typically dispatched within 24–48 business hours with live tracking details.</p>'],
            ['title' => 'Return and Refund Policy', 'slug' => 'return-and-refund-policy', 'content' => '<p>Eligible unused items in original packaging may be returned within 7 days of delivery.</p>'],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page + ['is_active' => true]);
        }
    }
}
