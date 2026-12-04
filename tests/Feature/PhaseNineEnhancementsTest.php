<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PhaseNineEnhancementsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_customer_can_cancel_own_pending_order_and_stock_restores(): void
    {
        $product = Product::where('sku', 'DA-PND-RSQ-002')->firstOrFail();
        $initialStock = $product->stock_quantity;

        $customer = User::create([
            'name' => 'Devika Rao',
            'email' => 'devika@example.com',
            'phone' => '9876543211',
            'password' => Hash::make('Password@123'),
            'is_admin' => false,
            'is_active' => true,
        ]);

        $this->actingAs($customer)->postJson('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertStatus(200);

        $this->actingAs($customer)->post('/checkout', [
            'customer_name' => 'Devika Rao',
            'customer_email' => 'devika@example.com',
            'customer_phone' => '9876543211',
            'shipping_address_line_1' => '88 Sanctuary Lane',
            'shipping_city' => 'Jaipur',
            'shipping_state' => 'Rajasthan',
            'shipping_postal_code' => '302001',
            'shipping_country' => 'India',
            'payment_method' => 'manual_upi',
            'transaction_reference' => 'UTR4455667788',
        ])->assertRedirect();

        $order = Order::where('user_id', $customer->id)->firstOrFail();
        $this->assertSame($initialStock - 2, $product->fresh()->stock_quantity);

        $this->actingAs($customer)
            ->post("/my-orders/{$order->order_number}/cancel")
            ->assertRedirect();

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame($initialStock, $product->fresh()->stock_quantity);

        // Cannot cancel once shipped
        $order->update(['status' => 'shipped']);
        $this->actingAs($customer)
            ->post("/my-orders/{$order->order_number}/cancel")
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertSame('shipped', $order->fresh()->status);
    }

    public function test_admin_can_manage_shipping_methods(): void
    {
        $admin = User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();

        $this->actingAs($admin)->get('/admin/shipping')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/shipping/create')->assertStatus(200);

        $this->actingAs($admin)->post('/admin/shipping', [
            'name' => 'Same Day Jaipur',
            'cost' => 149,
            'free_above_amount' => 2499,
            'estimated_days' => 'Same day',
            'is_active' => 1,
        ])->assertRedirect('/admin/shipping');

        $this->assertDatabaseHas('shipping_methods', ['code' => 'same_day_jaipur']);
    }

    public function test_cod_hidden_ai_slot_contrast_enquiries_hidden_and_admin_tables_use_icons(): void
    {
        $product = Product::where('sku', 'DA-PND-RSQ-002')->firstOrFail();

        // COD removed from /checkout & validation
        $this->postJson('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertStatus(200);

        $this->get('/checkout')
            ->assertStatus(200)
            ->assertDontSee('Cash on Delivery')
            ->assertSee('Manual UPI Transfer')
            ->assertSee('Manual Bank Transfer');

        $this->post('/checkout', [
            'customer_name' => 'Test User',
            'customer_email' => 'test-cod@example.com',
            'customer_phone' => '9876543210',
            'shipping_address_line_1' => '12 Main Rd',
            'shipping_city' => 'Mumbai',
            'shipping_state' => 'Maharashtra',
            'shipping_postal_code' => '400001',
            'shipping_country' => 'India',
            'payment_method' => 'cod',
        ])->assertSessionHasErrors('payment_method');

        // AI Assistant slot pill contrast class present
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('ai-slot-pill is-selected', false);

        // Enquiries removed from Admin sidebar + Gallery & Bookings & Products render proper tables + icon actions
        $admin = User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();
        $this->actingAs($admin)->get('/admin')
            ->assertStatus(200)
            ->assertDontSee('/admin/enquiries', false);

        // Submit a consultation booking so /admin/bookings has at least one row
        $this->post('/book', [
            'name' => 'Meera Joshi',
            'email' => 'meera@example.com',
            'phone' => '9876543219',
            'practice' => 'Tarot Guidance',
            'preferred_date' => now()->addDays(2)->format('Y-m-d'),
            'preferred_time' => 'Morning',
            'consent' => '1',
        ])->assertRedirect('/book');

        foreach (['/admin/gallery', '/admin/bookings', '/admin/products', '/admin/orders'] as $adminUrl) {
            $this->actingAs($admin)->get($adminUrl)
                ->assertStatus(200)
                ->assertSee('<table', false);
        }

        foreach (['/admin/bookings', '/admin/products', '/admin/categories', '/admin/crystals'] as $adminUrlWithRows) {
            $this->actingAs($admin)->get($adminUrlWithRows)
                ->assertStatus(200)
                ->assertSee('admin-icon-btn', false);
        }

        // Categories, meanings, crystals & gifting render linked product names instead of numeric IDs/counts only
        $pyrite = Product::where('sku', 'DA-BRC-PYR-001')->firstOrFail();
        $limitedPyriteName = \Illuminate\Support\Str::limit($pyrite->name, 28);
        foreach (['/admin/categories', '/admin/meanings', '/admin/crystals', '/admin/gifting'] as $catalogAdminUrl) {
            $this->actingAs($admin)->get($catalogAdminUrl)
                ->assertStatus(200)
                ->assertSee($limitedPyriteName);
        }
    }
}
