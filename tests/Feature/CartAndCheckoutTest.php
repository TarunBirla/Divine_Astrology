<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ShippingMethod;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CartAndCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_can_add_to_cart_apply_coupon_and_place_order_with_pending_payment(): void
    {
        $product = Product::where('sku', 'DA-BRC-PYR-001')->firstOrFail();
        $variant = ProductVariant::where('sku', 'DA-BRC-PYR-001-8MM')->firstOrFail();
        $initialStock = $variant->stock_quantity;
        $shipping = ShippingMethod::where('code', 'standard')->firstOrFail();

        $this->postJson('/cart/add', [
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ])->assertStatus(200)->assertJsonPath('drawer.item_count', 2);

        $this->post('/cart/coupon', ['coupon_code' => 'DIVINE10'])
            ->assertRedirect();

        $this->get('/cart')->assertStatus(200)->assertSee('DIVINE10');
        $this->get('/checkout')->assertStatus(200)->assertSee('Checkout')->assertSee('updateCheckoutQty');

        $cartItemId = \App\Models\CartItem::firstOrFail()->id;
        $this->patchJson("/cart/items/{$cartItemId}", ['quantity' => 3])
            ->assertStatus(200)
            ->assertJsonPath('drawer.item_count', 3)
            ->assertJsonStructure(['drawer' => ['subtotal', 'discount_total', 'shipping_total', 'tax_total', 'grand_total', 'items']]);
        $this->patchJson("/cart/items/{$cartItemId}", ['quantity' => 2])->assertStatus(200);

        $response = $this->post('/checkout', [
            'customer_name' => 'Priya Sharma',
            'customer_email' => 'priya@example.com',
            'customer_phone' => '9876543210',
            'shipping_address_line_1' => '42 Lotus Residency, MG Road',
            'shipping_city' => 'Jaipur',
            'shipping_state' => 'Rajasthan',
            'shipping_postal_code' => '302001',
            'shipping_country' => 'India',
            'shipping_method_id' => $shipping->id,
            'payment_method' => 'manual_upi',
            'transaction_reference' => 'UTR4123456789',
        ]);

        $order = Order::with(['items', 'payment.transactions'])->where('customer_email', 'priya@example.com')->firstOrFail();
        $response->assertRedirect(route('order.success', $order->tracking_token));

        $registeredUser = User::where('email', 'priya@example.com')->firstOrFail();
        $this->assertFalse($registeredUser->is_admin);
        $this->assertTrue(Hash::check(config('divine.default_customer_password', 'Divine@123'), $registeredUser->password));

        $this->assertFalse($order->is_guest);
        $this->assertSame($registeredUser->id, $order->user_id);
        $this->assertSame('pending', $order->status);
        $this->assertSame('manual_upi', $order->payment->payment_method);
        $this->assertSame('pending', $order->payment->status); // MUST stay pending until admin verifies
        $this->assertNull($order->payment->paid_at);
        $this->assertCount(1, $order->payment->transactions);

        // Stock decremented safely
        $variant->refresh();
        $this->assertSame($initialStock - 2, $variant->stock_quantity);

        // Order success shows auto-created credentials & tracking link
        $this->get(route('order.success', $order->tracking_token))
            ->assertStatus(200)
            ->assertSee($order->order_number)
            ->assertSee('Your Customer Account Has Been Created')
            ->assertSee('priya@example.com')
            ->assertSee(config('divine.default_customer_password', 'Divine@123'));

        $this->post('/track-order', [
            'order_number' => $order->order_number,
            'contact' => 'priya@example.com',
        ])->assertStatus(200)->assertSee($order->order_number);

        // Cart cleared
        $this->getJson('/cart/drawer')->assertJsonPath('item_count', 0);

        // Customer logs out and logs back in with email + fixed password to view order
        $this->post('/logout');
        $this->post('/login', [
            'email' => 'priya@example.com',
            'password' => config('divine.default_customer_password', 'Divine@123'),
        ])->assertRedirect(route('account.dashboard'));

        $this->get('/my-orders')
            ->assertStatus(200)
            ->assertSee($order->order_number);
    }

    public function test_guest_cart_merges_into_user_cart_on_login_and_registered_checkout_works(): void
    {
        $product = Product::where('sku', 'DA-PND-RSQ-002')->firstOrFail();

        $user = User::create([
            'name' => 'Rohan Verma',
            'email' => 'rohan@example.com',
            'phone' => '9988776655',
            'password' => Hash::make('Password@123'),
            'is_admin' => false,
            'is_active' => true,
        ]);

        // Guest adds item before logging in
        $this->postJson('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertStatus(200);

        // Customer logs in -> cart should merge
        $this->post('/login', [
            'email' => 'rohan@example.com',
            'password' => 'Password@123',
        ])->assertRedirect('/my-account');

        $this->getJson('/cart/drawer')
            ->assertStatus(200)
            ->assertJsonPath('item_count', 1);

        // Toggle wishlist
        $this->post('/wishlist/toggle', ['product_id' => $product->id])->assertRedirect();
        $this->get('/wishlist')->assertStatus(200)->assertSee($product->name);

        // Place UPI order as logged-in customer and save address
        $this->post('/checkout', [
            'customer_name' => 'Rohan Verma',
            'customer_email' => 'rohan@example.com',
            'customer_phone' => '9988776655',
            'shipping_address_line_1' => '18 Heritage Lane',
            'shipping_city' => 'Pune',
            'shipping_state' => 'Maharashtra',
            'shipping_postal_code' => '411001',
            'shipping_country' => 'India',
            'payment_method' => 'manual_upi',
            'transaction_reference' => 'UTR9988776655',
            'save_address' => '1',
        ])->assertRedirect();

        $order = Order::where('user_id', $user->id)->firstOrFail();
        $this->assertFalse($order->is_guest);
        $this->assertDatabaseHas('addresses', ['user_id' => $user->id, 'city' => 'Pune']);
        $this->get('/my-orders')->assertStatus(200)->assertSee($order->order_number);
    }
}
