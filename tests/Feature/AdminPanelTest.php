<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_non_admin_customer_cannot_access_admin_panel(): void
    {
        $customer = User::create([
            'name' => 'Regular Customer',
            'email' => 'customer@example.com',
            'password' => Hash::make('Password@123'),
            'is_admin' => false,
            'is_active' => true,
        ]);

        $this->actingAs($customer)->get('/admin')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/products')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/payments')->assertStatus(403);
    }

    public function test_admin_can_manage_products_variants_coupons_and_settings(): void
    {
        $admin = User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertStatus(200)->assertSee('Executive Overview');

        $this->actingAs($admin)->post('/admin/products', [
            'name' => 'Citrine Prosperity Tower',
            'sku' => 'DA-TOW-CIT-900',
            'price' => 1899,
            'stock_quantity' => 15,
            'low_stock_threshold' => 3,
            'is_active' => 1,
        ])->assertRedirect();

        $product = Product::where('sku', 'DA-TOW-CIT-900')->firstOrFail();

        // Assign product to multiple categories and verify it appears in both categories
        $catOne = \App\Models\Category::create(['name' => 'Multi Cat One', 'slug' => 'multi-cat-one', 'is_active' => true]);
        $catTwo = \App\Models\Category::create(['name' => 'Multi Cat Two', 'slug' => 'multi-cat-two', 'is_active' => true]);

        $this->actingAs($admin)->put("/admin/products/{$product->id}", [
            'name' => 'Citrine Prosperity Tower',
            'sku' => 'DA-TOW-CIT-900',
            'price' => 1899,
            'stock_quantity' => 15,
            'low_stock_threshold' => 3,
            'is_active' => 1,
            'categories' => [$catOne->id, $catTwo->id],
        ])->assertRedirect();

        $this->assertDatabaseHas('category_product', ['product_id' => $product->id, 'category_id' => $catOne->id]);
        $this->assertDatabaseHas('category_product', ['product_id' => $product->id, 'category_id' => $catTwo->id]);
        $this->get('/category/multi-cat-one')->assertStatus(200)->assertSee('Citrine Prosperity Tower');
        $this->get('/category/multi-cat-two')->assertStatus(200)->assertSee('Citrine Prosperity Tower');
        $this->get('/shop?category=multi-cat-two')->assertStatus(200)->assertSee('Citrine Prosperity Tower');

        $this->actingAs($admin)->post("/admin/products/{$product->id}/variants", [
            'name' => 'Tall 4-Inch',
            'sku' => 'DA-TOW-CIT-900-4IN',
            'price' => 2199,
            'stock_quantity' => 8,
        ])->assertRedirect();

        $this->assertDatabaseHas('product_variants', ['sku' => 'DA-TOW-CIT-900-4IN']);

        // Bulk delete & single AJAX delete without page refresh
        $extraA = Product::create([
            'category_id' => $product->category_id,
            'name' => 'Bulk Delete Item A',
            'slug' => 'bulk-delete-item-a',
            'sku' => 'BULK-A-1',
            'price' => 500,
            'stock_quantity' => 5,
            'is_active' => true,
        ]);
        $extraB = Product::create([
            'category_id' => $product->category_id,
            'name' => 'Bulk Delete Item B',
            'slug' => 'bulk-delete-item-b',
            'sku' => 'BULK-B-1',
            'price' => 600,
            'stock_quantity' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get('/admin/products')
            ->assertStatus(200)
            ->assertSee('adminProductsManager')
            ->assertSee('All Product Types')
            ->assertSee('Product Type')
            ->assertSee(json_encode(route('admin.products.bulk-destroy')), false);

        $pt = \App\Models\ProductType::create(['name' => 'Test Stones Type', 'slug' => 'test-stones-type', 'is_active' => true]);
        $extraA->productTypes()->attach($pt->id);

        $this->actingAs($admin)
            ->getJson('/admin/products?product_type_id=' . $pt->id)
            ->assertStatus(200)
            ->assertJsonPath('ok', true)
            ->assertJsonPath('total', 1)
            ->assertSee('Bulk Delete Item A')
            ->assertDontSee('Bulk Delete Item B');

        $this->actingAs($admin)
            ->deleteJson(route('admin.products.bulk-destroy'), ['ids' => [$extraA->id, $extraB->id]])
            ->assertStatus(200)
            ->assertJsonPath('ok', true)
            ->assertJsonPath('count', 2);

        $this->assertSoftDeleted('products', ['id' => $extraA->id]);
        $this->assertSoftDeleted('products', ['id' => $extraB->id]);

        $this->actingAs($admin)
            ->deleteJson(route('admin.products.destroy', $product))
            ->assertStatus(200)
            ->assertJsonPath('ok', true)
            ->assertJsonPath('deleted_id', $product->id);

        $this->assertSoftDeleted('products', ['id' => $product->id]);

        $this->actingAs($admin)->post('/admin/coupons', [
            'code' => 'FESTIVE15',
            'discount_type' => 'percentage',
            'discount_value' => 15,
            'min_order_amount' => 1000,
            'is_active' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('coupons', ['code' => 'FESTIVE15']);

        $this->actingAs($admin)->put('/admin/settings', [
            'site_name' => 'Crystal ऊर्जा',
            'support_email' => 'hello@divineastrology.com',
            'currency_code' => 'INR',
            'currency_symbol' => '₹',
            'gst_percentage' => 3,
            'manual_upi_id' => 'divine@okaxis',
        ])->assertRedirect();

        $this->assertSame('divine@okaxis', Setting::getValue('manual_upi_id'));
    }

    public function test_admin_payment_verification_and_order_cancellation_restores_stock(): void
    {
        $admin = User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();
        $product = Product::where('sku', 'DA-BRC-PYR-001')->firstOrFail();
        $variant = ProductVariant::where('sku', 'DA-BRC-PYR-001-8MM')->firstOrFail();
        $initialStock = $variant->stock_quantity;

        // Place guest order
        $this->postJson('/cart/add', [
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ])->assertStatus(200);

        $this->post('/checkout', [
            'customer_name' => 'Meera Nair',
            'customer_email' => 'meera@example.com',
            'customer_phone' => '9876501234',
            'shipping_address_line_1' => '12 Temple Street',
            'shipping_city' => 'Kochi',
            'shipping_state' => 'Kerala',
            'shipping_postal_code' => '682001',
            'shipping_country' => 'India',
            'payment_method' => 'manual_upi',
        ])->assertRedirect();

        $order = Order::with('payment')->where('customer_email', 'meera@example.com')->firstOrFail();
        $this->assertSame($initialStock - 2, $variant->fresh()->stock_quantity);

        // Admin manually verifies payment as paid
        $this->actingAs($admin)->patch("/admin/payments/{$order->payment->id}", [
            'status' => 'paid',
            'transaction_reference' => 'VERIFIED-UTR-777',
            'notes' => 'Confirmed in HDFC statement.',
        ])->assertRedirect();

        $payment = $order->payment->fresh('transactions');
        $this->assertSame('paid', $payment->status);
        $this->assertNotNull($payment->paid_at);
        $this->assertSame($admin->id, $payment->verified_by);
        $this->assertCount(2, $payment->transactions);

        // Admin cancels order -> stock must be restored
        $this->actingAs($admin)->patch("/admin/orders/{$order->id}", [
            'status' => 'cancelled',
            'admin_notes' => 'Customer requested cancellation.',
        ])->assertRedirect();

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame($initialStock, $variant->fresh()->stock_quantity);

        // Invoice & CSV export work
        $this->actingAs($admin)->get("/admin/orders/{$order->id}/invoice")->assertStatus(200)->assertSee($order->order_number);
        $this->actingAs($admin)->get('/admin/orders/export')->assertStatus(200);
    }

    public function test_admin_review_approval_updates_product_rating(): void
    {
        $admin = User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();
        $product = Product::where('sku', 'DA-CLU-AME-003')->firstOrFail();

        $review = Review::create([
            'product_id' => $product->id,
            'reviewer_name' => 'Ananya',
            'rating' => 5,
            'comment' => 'Gorgeous deep violet amethyst cluster!',
            'is_approved' => false,
        ]);

        $this->actingAs($admin)->post("/admin/reviews/{$review->id}/approve")->assertRedirect();

        $product->refresh();
        $this->assertSame(1, $product->reviews_count);
        $this->assertSame('5.00', (string) $product->rating_average);
    }
}
