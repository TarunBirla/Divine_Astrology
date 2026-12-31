<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\Product;
use App\Models\User;
use App\Services\DelhiveryService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GatewayTransactionsAndDelhiveryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_gateway_shipping_sync_route_and_shop_add_button_hover_class(): void
    {
        $this->get('/gateway-shipping-sync')
            ->assertStatus(200)
            ->assertSee('Razorpay &amp; Delhivery Schema Synced', false)
            ->assertSee('Token Configured');

        $cfg = app(DelhiveryService::class)->getConfig();
        $this->assertTrue($cfg['enabled']);
        $this->assertSame('production', $cfg['mode']);

        $this->get('/shop')
            ->assertStatus(200)
            ->assertSee('product-card-add-btn');
    }

    public function test_delhivery_pincode_manifest_and_tracking_flow_with_api_token(): void
    {
        $this->get('/gateway-shipping-sync')->assertStatus(200);

        Http::fake([
            'https://track.delhivery.com/c/api/pin-codes/json/*' => Http::response([
                'delivery_codes' => [
                    [
                        'postal_code' => [
                            'pin' => 302001,
                            'city' => 'Jaipur',
                            'state_code' => 'RJ',
                            'pre_paid' => 'Y',
                            'cod' => 'Y',
                            'pickup' => 'Y',
                            'remarks' => '',
                        ],
                    ],
                ],
            ], 200),
            'https://track.delhivery.com/api/kinko/v1/invoice/charges/.json*' => Http::response([
                [
                    'total_amount' => 65.20,
                ],
            ], 200),
            'https://track.delhivery.com/api/cmu/create.json' => Http::response([
                'success' => true,
                'packages' => [
                    [
                        'status' => 'Success',
                        'waybill' => 'DLV1234567890',
                    ],
                ],
            ], 200),
            'https://track.delhivery.com/api/v1/packages/json/*' => Http::response([
                'ShipmentData' => [
                    [
                        'Shipment' => [
                            'AWB' => 'DLV1234567890',
                            'Status' => [
                                'Status' => 'In Transit',
                                'StatusLocation' => 'Jaipur Hub',
                                'Instructions' => 'Arrived at hub',
                            ],
                            'Scans' => [],
                        ],
                    ],
                ],
            ], 200),
        ]);

        // 1. Pincode Serviceability Check + Delhivery Live Rate (65.20 -> rounded up to 66)
        $this->getJson('/shipping/check-pincode?pincode=302001')
            ->assertStatus(200)
            ->assertJsonPath('ok', true)
            ->assertJsonPath('serviceable', true)
            ->assertJsonPath('city', 'Jaipur')
            ->assertJsonPath('delhivery_rate', 66);

        // With an item < ₹2,000 in cart, rounded-up Delhivery rate (₹66) applies
        $cheapProduct = Product::active()->where('price', '<', 2000)->firstOrFail();
        $this->postJson('/cart/add', ['product_id' => $cheapProduct->id, 'quantity' => 1])->assertStatus(200);
        $this->getJson('/shipping/check-pincode?pincode=302001')
            ->assertStatus(200)
            ->assertJsonPath('totals.shipping_total', 66);

        // Above ₹2,000, shipping becomes free (₹0)
        $this->postJson('/cart/add', ['product_id' => $cheapProduct->id, 'quantity' => 3])->assertStatus(200);
        $this->getJson('/shipping/check-pincode?pincode=302001')
            ->assertStatus(200)
            ->assertJsonPath('totals.shipping_total', 0);

        // Clear guest cart before logged-in customer checkout
        $this->delete('/cart/clear');

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'track.delhivery.com/c/api/pin-codes/json/')
                && $request->hasHeader('Authorization', 'Token fbaa767886731b5a848c15460eb4a421718c1ccf');
        });

        // 2. Create order and manifest + track via Delhivery as Admin
        $customer = User::create([
            'name' => 'Meera Joshi',
            'email' => 'meera@example.com',
            'phone' => '9876501234',
            'password' => Hash::make('Password@123'),
            'is_admin' => false,
            'is_active' => true,
        ]);

        $product = Product::active()->firstOrFail();
        $this->actingAs($customer)->postJson('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertStatus(200);

        $this->actingAs($customer)->post('/checkout', [
            'customer_name' => 'Meera Joshi',
            'customer_email' => 'meera@example.com',
            'customer_phone' => '9876501234',
            'shipping_address_line_1' => '15 MI Road',
            'shipping_city' => 'Jaipur',
            'shipping_state' => 'Rajasthan',
            'shipping_postal_code' => '302001',
            'shipping_country' => 'India',
            'payment_method' => 'manual_upi',
        ])->assertRedirect();

        $order = Order::where('customer_email', 'meera@example.com')->firstOrFail();
        $admin = User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();

        $this->actingAs($admin)
            ->post("/admin/orders/{$order->id}/delhivery/manifest")
            ->assertRedirect()
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame('Delhivery', $order->courier_name);
        $this->assertSame('DLV1234567890', $order->delhivery_waybill);
        $this->assertSame('packed', $order->status);

        $this->actingAs($admin)
            ->post("/admin/orders/{$order->id}/delhivery/track")
            ->assertRedirect()
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame('In Transit', $order->delhivery_status);
        $this->assertSame('Jaipur Hub', $order->delhivery_last_location);
        $this->assertSame('shipped', $order->status);

        $this->assertDatabaseHas('delhivery_logs', [
            'order_id' => $order->id,
            'action' => 'manifest',
            'waybill' => 'DLV1234567890',
            'is_success' => 1,
        ]);

        // Public track page & customer order detail show Delhivery tracking ID
        $this->get('/track-order?token=' . $order->tracking_token)
            ->assertStatus(200)
            ->assertSee('DLV1234567890')
            ->assertSee('Jaipur Hub');
    }

    public function test_razorpay_live_mode_and_user_plus_admin_transactions_pagination_and_filters(): void
    {
        $admin = User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();

        // Configure Live Razorpay + Delhivery in Admin Settings
        $this->actingAs($admin)->put('/admin/settings', [
            'site_name' => 'Crystal ऊर्जा',
            'support_email' => 'care@example.com',
            'currency_code' => 'INR',
            'currency_symbol' => '₹',
            'gst_percentage' => 0,
            'razorpay_enabled' => '1',
            'razorpay_mode' => 'live',
            'razorpay_key_id' => 'rzp_live_CrystalUrja999',
            'razorpay_key_secret' => 'live_secret_key_for_test_999',
            'delhivery_enabled' => '1',
            'delhivery_mode' => 'production',
            'delhivery_api_token' => 'fbaa767886731b5a848c15460eb4a421718c1ccf',
            'delhivery_pickup_location' => 'Crystal Urja Warehouse',
            'delhivery_origin_pincode' => '302001',
        ])->assertRedirect();

        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::response([
                'id' => 'order_LiveRzp001',
                'amount' => 90000,
                'currency' => 'INR',
            ], 200),
            'https://api.razorpay.com/v1/payments/pay_LiveRzp001' => Http::response([
                'id' => 'pay_LiveRzp001',
                'method' => 'upi',
                'status' => 'captured',
                'vpa' => 'aarti@okicici',
            ], 200),
        ]);

        $customer = User::create([
            'name' => 'Aarti Verma',
            'email' => 'aarti@example.com',
            'phone' => '9811223344',
            'password' => Hash::make('Password@123'),
            'is_admin' => false,
            'is_active' => true,
        ]);

        $product = Product::active()->firstOrFail();
        $this->actingAs($customer)->postJson('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertStatus(200);

        $orderRes = $this->actingAs($customer)
            ->postJson('/checkout/razorpay/order')
            ->assertStatus(200)
            ->assertJsonPath('ok', true)
            ->assertJsonPath('is_demo', false)
            ->assertJsonPath('order_id', 'order_LiveRzp001');

        $sig = hash_hmac('sha256', 'order_LiveRzp001|pay_LiveRzp001', 'live_secret_key_for_test_999');

        $this->actingAs($customer)->postJson('/checkout/razorpay/verify', [
            'customer_name' => 'Aarti Verma',
            'customer_email' => 'aarti@example.com',
            'customer_phone' => '9811223344',
            'shipping_address_line_1' => '22 Hill View',
            'shipping_city' => 'Mumbai',
            'shipping_state' => 'Maharashtra',
            'shipping_postal_code' => '400001',
            'shipping_country' => 'India',
            'payment_method' => 'razorpay',
            'razorpay_order_id' => 'order_LiveRzp001',
            'razorpay_payment_id' => 'pay_LiveRzp001',
            'razorpay_signature' => $sig,
        ])->assertStatus(200)->assertJsonPath('ok', true);

        $order = Order::with('payment')->where('customer_email', 'aarti@example.com')->firstOrFail();
        $this->assertSame('confirmed', $order->status);
        $this->assertSame('live', $order->payment->gateway_mode);
        $this->assertSame('upi', $order->payment->gateway_method);
        $this->assertSame('pay_LiveRzp001', $order->payment->gateway_payment_id);

        // User Transactions Page (filtered + isolated)
        $this->actingAs($customer)
            ->get('/my-transactions?status=paid&payment_method=razorpay&q=pay_LiveRzp001')
            ->assertStatus(200)
            ->assertSee('pay_LiveRzp001')
            ->assertSee($order->order_number);

        // Admin Payments & Transactions Log with filters & export
        $this->actingAs($admin)
            ->get('/admin/payments?status=paid&gateway_mode=live&q=pay_LiveRzp001')
            ->assertStatus(200)
            ->assertSee('pay_LiveRzp001')
            ->assertSee('Aarti Verma');

        $this->actingAs($admin)
            ->get('/admin/payments/transactions?status=paid&payment_method=razorpay&gateway_mode=live&q=pay_LiveRzp001')
            ->assertStatus(200)
            ->assertSee('pay_LiveRzp001')
            ->assertSee($order->order_number);

        $this->actingAs($admin)
            ->get('/admin/payments/export?status=paid')
            ->assertStatus(200);

        // Placeholder rzp_live_YOUR_KEY_ID stays safely in Demo mode instead of hitting Razorpay 401
        config([
            'divine.razorpay.mode' => 'live',
            'divine.razorpay.key_id' => 'rzp_live_YOUR_KEY_ID',
            'divine.razorpay.key_secret' => 'YOUR_LIVE_KEY_SECRET',
        ]);
        \App\Models\Setting::setValue('razorpay_key_id', 'rzp_live_YOUR_KEY_ID', 'payment');
        \App\Models\Setting::setValue('razorpay_key_secret', 'YOUR_LIVE_KEY_SECRET', 'payment');
        $placeholderCfg = app(\App\Services\RazorpayService::class)->getConfig();
        $this->assertTrue($placeholderCfg['is_demo']);
        $this->assertTrue($placeholderCfg['is_placeholder']);

        $this->getJson('/clear-cache')
            ->assertStatus(200)
            ->assertJsonPath('ok', true);

        // Old DB placeholder/incomplete keys & stale demo mode never block real .env credentials (including rzp_test_*)
        \App\Models\Setting::setValue('razorpay_mode', 'demo', 'payment');
        \App\Models\Setting::setValue('razorpay_key_id', 'rzp_test_CrystalUrjaDemo', 'payment');
        \App\Models\Setting::setValue('razorpay_key_secret', 'demo_secret_key_for_local_testing', 'payment');
        config([
            'divine.razorpay.mode' => 'live',
            'divine.razorpay.key_id' => 'rzp_test_RealEnvTestKey1',
            'divine.razorpay.key_secret' => 'real_env_secret_999',
        ]);
        $envTestKeyCfg = app(\App\Services\RazorpayService::class)->getConfig();
        $this->assertFalse($envTestKeyCfg['is_demo']);
        $this->assertTrue($envTestKeyCfg['is_test_key']);
        $this->assertSame('live', $envTestKeyCfg['mode']);
        $this->assertSame('env', $envTestKeyCfg['source']);

        config([
            'divine.razorpay.mode' => 'live',
            'divine.razorpay.key_id' => 'rzp_live_RealEnvKey999',
            'divine.razorpay.key_secret' => 'real_env_secret_999',
        ]);
        $envLiveCfg = app(\App\Services\RazorpayService::class)->getConfig();
        $this->assertFalse($envLiveCfg['is_demo']);
        $this->assertFalse($envLiveCfg['is_test_key']);
        $this->assertSame('live', $envLiveCfg['mode']);
        $this->assertSame('env', $envLiveCfg['source']);

        // Admin Settings Connection Tester endpoints
        Http::fake([
            'https://api.razorpay.com/v1/orders*' => Http::response(['entity' => 'collection', 'items' => []], 200),
            'https://track.delhivery.com/c/api/pin-codes/json/*' => Http::response([
                'delivery_codes' => [
                    ['postal_code' => ['pin' => 302001, 'city' => 'Jaipur', 'state_code' => 'RJ', 'pre_paid' => 'Y']],
                ],
            ], 200),
        ]);

        $this->actingAs($admin)
            ->postJson('/admin/settings/test-razorpay')
            ->assertStatus(200)
            ->assertJsonPath('ok', true);

        $this->actingAs($admin)
            ->postJson('/admin/settings/test-delhivery')
            ->assertStatus(200)
            ->assertJsonPath('ok', true);
    }
}
