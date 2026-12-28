<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\RazorpayService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CuratedCatalogAndRazorpayTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_catalog_reset_route_purges_old_items_and_seeds_curated_catalog_with_valid_images_and_4_banners(): void
    {
        // Confirm starter seeder had different categories before reset
        $this->assertTrue(Category::where('slug', 'pendants')->exists());

        $this->get('/catalog-reset')
            ->assertStatus(200)
            ->assertSee('Catalog Reset &amp; Curated Sync', false)
            ->assertSee('Active Categories');

        // Old categories & non-curated items must be gone
        $this->assertFalse(Category::withTrashed()->where('slug', 'pendants')->exists());
        $this->assertFalse(Category::withTrashed()->where('slug', 'pooja-articles')->exists());
        $this->assertFalse(Category::withTrashed()->where('slug', 'crystals-bracelets')->exists());
        $this->assertFalse(Category::withTrashed()->where('slug', 'crystal-trees')->exists());
        $this->assertFalse(Category::withTrashed()->where('slug', 'rudraksh-bracelets')->exists());
        $this->assertFalse(Category::withTrashed()->where('slug', 'crystal-stones')->exists());
        $this->assertFalse(Product::withTrashed()->where('sku', 'DA-BRC-PYR-001')->exists());

        // Exactly the 6 requested By-Category collections exist
        $this->assertSame(6, Category::count());
        foreach ([
            'health-and-wellness-crystals',
            'child-crystals',
            'career-growth-crystals',
            'financial-growth-crystals',
            'protection-crystals',
            'love-and-harmony-crystals',
        ] as $slug) {
            $this->assertTrue(Category::where('slug', $slug)->exists(), "Missing expected category: {$slug}");
        }

        // All 25 Crystal Trees exist at uniform ₹1,399 rate
        $trees = Product::where('sku', 'like', 'CU-TRE-%')->get();
        $this->assertCount(25, $trees);
        foreach ($trees as $tree) {
            $this->assertSame(1399.00, (float) $tree->price, "Expected ₹1,399 for {$tree->name}");
        }

        // Standard Prepaid Shipping synced to Flat ₹70 below ₹1,499 & Free ₹1,499+
        $this->assertDatabaseHas('shipping_methods', [
            'code' => 'standard',
            'cost' => 70.00,
            'free_above_amount' => 1499.00,
            'is_active' => 1,
        ]);

        // Exact 7 Crystal Stones weight variants (50gm & 100gm) with updated ₹699 prices
        $roseStone = Product::where('slug', 'rose-quartz-crystal-stone')->firstOrFail();
        $this->assertDatabaseHas('product_variants', ['product_id' => $roseStone->id, 'name' => '50gm', 'price' => 399.00]);
        $this->assertDatabaseHas('product_variants', ['product_id' => $roseStone->id, 'name' => '100gm', 'price' => 699.00]);

        $greenStone = Product::where('slug', 'green-aventurine-crystal-stone')->firstOrFail();
        $this->assertDatabaseHas('product_variants', ['product_id' => $greenStone->id, 'name' => '100gm', 'price' => 699.00]);

        $amethystStone = Product::where('slug', 'amethyst-crystal-stone')->firstOrFail();
        $this->assertDatabaseHas('product_variants', ['product_id' => $amethystStone->id, 'name' => '100gm', 'price' => 699.00]);

        $pyriteStone = Product::where('slug', 'pyrite-crystal-stone')->firstOrFail();
        $this->assertDatabaseHas('product_variants', ['product_id' => $pyriteStone->id, 'name' => '50gm', 'price' => 449.00]);
        $this->assertDatabaseHas('product_variants', ['product_id' => $pyriteStone->id, 'name' => '100gm', 'price' => 849.00]);

        $seleniteStone = Product::where('slug', 'selenite-crystal-stone')->firstOrFail();
        $this->assertDatabaseHas('product_variants', ['product_id' => $seleniteStone->id, 'name' => '50gm', 'price' => 299.00]);
        $this->assertDatabaseHas('product_variants', ['product_id' => $seleniteStone->id, 'name' => '100gm', 'price' => 549.00]);

        // Every seeded product has at least 1 primary image AND its file physically exists in public/
        foreach (Product::with('primaryImage')->get() as $product) {
            $this->assertNotNull($product->primaryImage, "Missing image for {$product->name}");
            $this->assertFileExists(public_path($product->primaryImage->image_path), "Missing physical image file for {$product->name}");
        }

        // All 6 curated By Category collections match strictly their specified crystal lists (zero leakage)
        $expectedCategoryCrystals = [
            'health-and-wellness-crystals' => ['bloodstone', 'amazonite', 'blue-apatite', 'petrified-wood', 'red-jasper', 'multi-fluorite', 'carnelian'],
            'child-crystals' => ['multi-fluorite', 'red-jasper', 'sodalite', 'clear-quartz', 'kunzite', 'carnelian'],
            'career-growth-crystals' => ['tree-agate', 'tiger-eye', 'lepidolite', 'unakite', 'vasonite', 'prehnite'],
            'financial-growth-crystals' => ['pyrite', 'carnelian', 'amethyst', 'green-aventurine', 'citrine'],
            'protection-crystals' => ['black-tourmaline', 'labradorite', 'smoky-quartz', 'rainbow-moonstone', 'black-obsidian'],
            'love-and-harmony-crystals' => ['rose-quartz', 'lapis-lazuli', 'howlite', 'clear-quartz', 'vasonite', 'moss-agate'],
        ];

        foreach ($expectedCategoryCrystals as $categorySlug => $allowedCrystalSlugs) {
            $category = \App\Models\Category::where('slug', $categorySlug)->firstOrFail();
            $productsInCategory = Product::active()
                ->with('crystals')
                ->where(function ($q) use ($category) {
                    $q->where('category_id', $category->id)
                        ->orWhereHas('meanings', fn ($mq) => $mq->where('slug', $category->slug));
                })
                ->get();

            $this->assertNotEmpty($productsInCategory, "Expected products in category {$categorySlug}");

            foreach ($productsInCategory as $product) {
                $productCrystals = $product->crystals->pluck('slug')->all();
                $this->assertNotEmpty($productCrystals, "Product {$product->slug} in {$categorySlug} has no crystal mapped");
                $this->assertEmpty(
                    array_diff($productCrystals, $allowedCrystalSlugs),
                    "Unexpected crystal(s) [" . implode(',', $productCrystals) . "] found in {$categorySlug} via {$product->slug}"
                );
            }
        }

        // Wellness & Protection categories verify exact crystals and exclude off-category items
        $this->get('/category/health-and-wellness-crystals')
            ->assertStatus(200)
            ->assertSee('Bloodstone Bracelet')
            ->assertSee('Blue Apatite Bracelet')
            ->assertSee('Petrified Wood Bracelet')
            ->assertDontSee('Pyrite Bracelet')
            ->assertDontSee('7 Chakra')
            ->assertDontSee('Selenite')
            ->assertDontSee('Sulemani Hakik Bracelet')
            ->assertDontSee('Feroza Bracelet');

        $this->get('/category/career-growth-crystals')
            ->assertStatus(200)
            ->assertSee('Tree Agate Bracelet')
            ->assertSee('Lepidolite Bracelet')
            ->assertSee('Vasonite Bracelet')
            ->assertSee('Prehnite Bracelet')
            ->assertDontSee('Pyrite Bracelet');

        $this->get('/category/protection-crystals')
            ->assertStatus(200)
            ->assertSee('Black Tourmaline Bracelet')
            ->assertDontSee('Amethyst Bracelet')
            ->assertDontSee('Panch Mukhi')
            ->assertDontSee('7 Chakra')
            ->assertDontSee('Selenite');

        $this->get('/shop?q=Crystal+Tree')
            ->assertStatus(200)
            ->assertSee('Showing 25 ethically curated pieces')
            ->assertSee('1,399');

        $this->get('/shop?q=7+Chakra+Crystal+Tree')
            ->assertStatus(200)
            ->assertSee('7 Chakra Crystal Tree')
            ->assertSee('1,399');

        // 4 theme Hero Banners exist + highlight CTA class renders on Home
        $this->assertSame(4, Banner::active()->where('placement', 'hero')->count());
        foreach (Banner::active()->where('placement', 'hero')->get() as $banner) {
            $this->assertFileExists(public_path($banner->image_path));
        }

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('hero-btn-highlight')
            ->assertSee('images/banners/hero-1.jpg')
            ->assertSee('images/banners/hero-4.jpg');

        // H.R.C. Selenite Bracelet certificate + assets exist and render on /certificates
        $this->assertDatabaseHas('certificates', ['certificate_number' => 'HRCB0330552']);
        $this->assertFileExists(public_path('images/certificates/hrc-selenite-bracelet-certificate.jpg'));
        $this->assertFileExists(public_path('images/thumbs/certificates/hrc-selenite-bracelet-certificate.jpg'));
        $this->get('/certificates')
            ->assertStatus(200)
            ->assertSee('Selenite Bracelet Identification Certificate')
            ->assertSee('HRCB0330552')
            ->assertSee('hrc-selenite-bracelet-certificate.jpg');
    }

    public function test_razorpay_demo_checkout_flow_and_admin_settings_work(): void
    {
        config([
            'divine.razorpay.enabled' => true,
            'divine.razorpay.mode' => 'demo',
            'divine.razorpay.key_id' => 'rzp_test_CrystalUrjaDemo',
            'divine.razorpay.key_secret' => 'demo_secret_key_for_local_testing',
        ]);

        $this->get('/catalog-reset')->assertStatus(200);

        $stone = Product::where('slug', 'rose-quartz-crystal-stone')->firstOrFail();
        $variant = ProductVariant::where('product_id', $stone->id)->where('name', '100gm')->firstOrFail();

        $this->postJson('/cart/add', [
            'product_id' => $stone->id,
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ])->assertStatus(200);

        $this->get('/checkout')
            ->assertStatus(200)
            ->assertSee('Razorpay Instant Checkout')
            ->assertSee('Demo Mode')
            ->assertSee('remember_customer: false')
            ->assertDontSee('Manual UPI Transfer')
            ->assertDontSee('Manual Bank Transfer')
            ->assertDontSee('UTR / Transaction Reference');

        // Prepaid Domestic Shipping: Orders below ₹1,499 charge Flat ₹70; Orders ₹1,499+ get FREE Standard Shipping
        $this->getJson('/cart/drawer')
            ->assertStatus(200)
            ->assertJsonPath('subtotal', 699)
            ->assertJsonPath('grand_total', 769);
        $this->assertSame(70.0, (float) app(\App\Services\CartService::class)->getSummary()['shipping_total']);

        $tree = Product::where('slug', '7-chakra-crystal-tree')->firstOrFail();
        $this->postJson('/cart/add', [
            'product_id' => $tree->id,
            'quantity' => 1,
        ])->assertStatus(200)
            ->assertJsonPath('drawer.subtotal', 2098)
            ->assertJsonPath('drawer.grand_total', 2098);
        $this->assertSame(0.0, (float) app(\App\Services\CartService::class)->getSummary()['shipping_total']);

        // Restore single 100gm stone cart for Razorpay test
        $cartItem = \App\Models\CartItem::where('product_id', $tree->id)->first();
        if ($cartItem) {
            $this->delete('/cart/items/' . $cartItem->id);
        }

        $orderInit = $this->postJson('/checkout/razorpay/order')
            ->assertStatus(200)
            ->assertJsonPath('ok', true)
            ->assertJsonPath('is_demo', true);

        $rzpOrderId = $orderInit->json('order_id');
        $rzpPaymentId = $orderInit->json('demo_payment_id');
        $rzpSig = $orderInit->json('demo_signature');

        // Tampered signature must fail strictly
        $this->postJson('/checkout/razorpay/verify', [
            'customer_name' => 'Rohan Sharma',
            'customer_email' => 'rohan@example.com',
            'customer_phone' => '9876543210',
            'shipping_address_line_1' => '12 MG Road',
            'shipping_city' => 'Delhi',
            'shipping_state' => 'Delhi',
            'shipping_postal_code' => '110001',
            'shipping_country' => 'India',
            'payment_method' => 'razorpay',
            'razorpay_order_id' => $rzpOrderId,
            'razorpay_payment_id' => $rzpPaymentId,
            'razorpay_signature' => 'invalid_signature',
        ])->assertStatus(422);

        // Valid signature confirms order and marks Razorpay payment paid
        $this->postJson('/checkout/razorpay/verify', [
            'customer_name' => 'Rohan Sharma',
            'customer_email' => 'rohan@example.com',
            'customer_phone' => '9876543210',
            'shipping_address_line_1' => '12 MG Road',
            'shipping_city' => 'Delhi',
            'shipping_state' => 'Delhi',
            'shipping_postal_code' => '110001',
            'shipping_country' => 'India',
            'payment_method' => 'razorpay',
            'razorpay_order_id' => $rzpOrderId,
            'razorpay_payment_id' => $rzpPaymentId,
            'razorpay_signature' => $rzpSig,
        ])->assertStatus(200)->assertJsonPath('ok', true);

        $order = Order::with('payment')->where('customer_email', 'rohan@example.com')->firstOrFail();
        $this->assertSame('confirmed', $order->status);
        $this->assertSame('razorpay', $order->payment->payment_method);
        $this->assertSame('paid', $order->payment->status);
        $this->assertNotNull($order->payment->paid_at);

        // Admin Settings saves Razorpay keys cleanly
        $admin = User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();
        $this->actingAs($admin)
            ->put('/admin/settings', [
                'site_name' => 'Crystal ऊर्जा',
                'support_email' => 'care@example.com',
                'currency_code' => 'INR',
                'currency_symbol' => '₹',
                'gst_percentage' => 0,
                'razorpay_enabled' => '1',
                'razorpay_mode' => 'live',
                'razorpay_key_id' => 'rzp_live_1234567890abcd',
                'razorpay_key_secret' => 'live_secret_value_123456',
            ])->assertRedirect();

        $cfg = app(RazorpayService::class)->getConfig();
        $this->assertFalse($cfg['is_demo']);
        $this->assertSame('rzp_live_1234567890abcd', $cfg['key_id']);
    }
}
