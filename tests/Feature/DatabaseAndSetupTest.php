<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Crystal;
use App\Models\Meaning;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseAndSetupTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_core_tables_exist_after_migration(): void
    {
        $tables = [
            'users', 'roles', 'permissions', 'role_user', 'permission_role',
            'addresses', 'categories', 'meanings', 'crystals', 'gifting_categories',
            'products', 'product_images', 'product_attributes', 'product_variants',
            'meaning_product', 'crystal_product', 'gifting_category_product',
            'coupons', 'coupon_usages', 'shipping_methods', 'carts', 'cart_items',
            'wishlists', 'orders', 'order_items', 'payments', 'payment_transactions',
            'reviews', 'banners', 'pages', 'blogs', 'enquiries',
            'newsletter_subscribers', 'inventory_transactions', 'settings',
            'certificates', 'gallery_items', 'navigation_items',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Missing expected table: {$table}");
        }
    }

    public function test_seeders_are_idempotent_and_relationships_work(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class); // Run twice to confirm idempotency

        $this->assertSame(1, User::where('email', config('divine.installation.default_admin_email'))->count());
        $admin = User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();

        $this->assertTrue($admin->is_admin);
        $this->assertTrue($admin->hasRole('super-admin'));
        $this->assertTrue($admin->hasPermission('products.create'));

        $product = Product::with(['category', 'variants', 'meanings', 'crystals', 'giftingCategories'])
            ->where('sku', 'DA-BRC-PYR-001')
            ->firstOrFail();

        $this->assertInstanceOf(Category::class, $product->category);
        $this->assertCount(2, $product->variants);
        $this->assertTrue($product->meanings->contains(fn (Meaning $m) => $m->slug === 'wealth-abundance'));
        $this->assertTrue($product->crystals->contains(fn (Crystal $c) => $c->slug === 'pyrite'));
    }

    public function test_hitting_setup_route_creates_database_and_locks_permanently(): void
    {
        $this->get('/setup')
            ->assertStatus(200)
            ->assertSee('Database Created &amp; Seeded Successfully', false)
            ->assertSee(config('divine.installation.default_admin_email'));

        $this->assertFileExists($this->testInstallLockPath);
        $this->assertDatabaseHas('users', [
            'email' => config('divine.installation.default_admin_email'),
            'is_admin' => 1,
        ]);

        // Second hit to /setup must return 404 permanently
        $this->get('/setup')->assertStatus(404);
    }

    public function test_db_upgrade_route_preserves_existing_data_and_seeds_certificates_and_gallery(): void
    {
        $this->seed(DatabaseSeeder::class);

        $existingProduct = Product::where('sku', 'DA-BRC-PYR-001')->firstOrFail();
        $originalPrice = (float) $existingProduct->price;

        $this->get('/db-upgrade')
            ->assertStatus(200)
            ->assertSee('Tables Updated &amp; Data Pushed Successfully', false)
            ->assertSee('8 Records Active')
            ->assertSee('10 Photos Active')
            ->assertSee('7 Menus &bull;', false)
            ->assertSee('Products &amp; Photos Synced', false)
            ->assertSee('Chatbot Tables Synced (7 Tables)', false);

        // Existing product was preserved without overwriting its price or SKU
        $this->assertSame($originalPrice, (float) $existingProduct->fresh()->price);
        $this->assertGreaterThanOrEqual(80, Product::count());
        $this->assertSame(0, Product::whereDoesntHave('images')->count());

        $this->assertDatabaseHas('certificates', ['student_id' => 'AVV_LK_1047']);
        $this->assertDatabaseHas('certificates', ['student_id' => 'AVV_CH_1576']);
        $this->assertDatabaseHas('certificates', ['certificate_number' => 'HRCB0330552']);
        $this->assertSame(10, \App\Models\GalleryItem::count());
        $this->assertGreaterThanOrEqual(30, Crystal::count());
        $this->assertSame(7, \App\Models\NavigationItem::roots()->count());
        $this->assertGreaterThanOrEqual(200, \App\Models\NavigationItem::count());
        $this->assertDatabaseHas('crystals', ['name' => 'Pyrite', 'chakra' => 'Root', 'element' => 'Earth']);
        $this->assertDatabaseHas('crystals', ['name' => 'Vasonite', 'chakra' => 'Root / Heart', 'element' => 'Earth / Air']);

        // Every seeded Category, Meaning, Crystal, and GiftingCategory has at least one active product
        $this->assertSame(0, Category::active()->whereDoesntHave('products', fn ($q) => $q->active())->count());
        $this->assertSame(0, Meaning::active()->whereDoesntHave('products', fn ($q) => $q->active())->count());
        $this->assertSame(0, Crystal::active()->whereDoesntHave('products', fn ($q) => $q->active())->count());
        $this->assertSame(0, \App\Models\GiftingCategory::active()->whereDoesntHave('products', fn ($q) => $q->active())->count());

        // Representative category, meaning, crystal, color, decor, jewellery, and gifting pages render real products + images
        $this->get('/category/buddha')->assertStatus(200)->assertSee('prod-buddha-decor.jpg');
        $this->get('/category/customized-bracelet')->assertStatus(200)->assertSee('prod-gemstone-jewellery.jpg');
        $this->get('/meaning/abundance')->assertStatus(200)->assertSee('Natural Pyrite Abundance Bracelet');
        $this->get('/crystal/selenite')->assertStatus(200)->assertSee('images/products/');
        $this->get('/shop?color=purple')->assertStatus(200)->assertSee('images/products/');
        $this->get('/gifting/corporate-gifts')->assertStatus(200)->assertSee('images/products/');

        // Crystal ऊर्जा PDF Bracelet Catalog, Multi Fluorite, Amazonite Bracelet, 50gm/100gm tumbles & Consultation Slots synced
        $this->assertDatabaseHas('products', ['name' => 'Multi Fluorite', 'price' => 950.00]);
        $this->assertDatabaseHas('products', ['name' => 'Amazonite Bracelet', 'price' => 1020.00]);
        $this->assertDatabaseHas('products', ['name' => 'Green Aventurine Bracelet', 'price' => 900.00]);
        $this->assertDatabaseHas('products', ['name' => 'Rose Quartz Tumbles', 'price' => 399.00]);
        $this->assertDatabaseHas('product_variants', ['name' => '50gm', 'price' => 399.00]);
        $this->assertDatabaseHas('product_variants', ['name' => '100gm', 'price' => 749.00]);
        $this->assertDatabaseHas('product_variants', ['name' => '50gm', 'price' => 299.00]); // Selenite 50gm
        $this->assertDatabaseHas('product_variants', ['name' => '100gm', 'price' => 549.00]); // Selenite 100gm
        $this->assertGreaterThanOrEqual(49, \App\Models\ConsultationSlot::count());

        // Hidden header roots (By Color, Decor, Jewellery) are deactivated
        $this->assertDatabaseHas('navigation_items', ['group_key' => 'color', 'is_active' => 0]);
        $this->assertDatabaseHas('navigation_items', ['group_key' => 'decor', 'is_active' => 0]);
        $this->assertDatabaseHas('navigation_items', ['group_key' => 'jewellery', 'is_active' => 0]);

        // All 7 Phase 2 chatbot tables & initial rules are synced non-destructively via /db-upgrade
        foreach ([
            'chatbot_intents',
            'chatbot_intent_keywords',
            'chatbot_conversations',
            'chatbot_messages',
            'chatbot_faqs',
            'chatbot_product_intentions',
            'chatbot_product_mappings',
        ] as $chatbotTable) {
            $this->assertTrue(Schema::hasTable($chatbotTable));
        }
        $this->assertSame(19, \App\Models\ChatbotIntent::count());
        $this->assertSame(8, \App\Models\ChatbotProductIntention::count());
        $this->assertGreaterThanOrEqual(5, \App\Models\ChatbotFaq::count());
    }

    public function test_certificates_sync_route_adds_all_certificates_and_images_exist(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/certificates-sync')
            ->assertStatus(200)
            ->assertSee('Certificates Synced Successfully')
            ->assertSee('8 certificates synced');

        $expectedFiles = [
            'images/certificates/myastro-certified-astrologer.jpg',
            'images/certificates/vedic-astrology-course.jpg',
            'images/certificates/pendulum-dowsing-herb-course.jpg',
            'images/certificates/numerology-course.jpg',
            'images/certificates/candle-magic-spell-course.jpg',
        ];

        foreach ($expectedFiles as $rel) {
            $this->assertFileExists(public_path($rel));
            $thumb = str_replace('images/certificates/', 'images/thumbs/certificates/', $rel);
            $this->assertFileExists(public_path($thumb));
        }

        $this->assertDatabaseHas('certificates', ['certificate_number' => 'MYASTRO 297']);
        $this->assertDatabaseHas('certificates', ['slug' => 'vedic-astrology-basic-to-pro-course']);
        $this->assertDatabaseHas('certificates', ['slug' => 'pendulum-dowsing-and-magical-herb-course']);
        $this->assertDatabaseHas('certificates', ['slug' => 'three-weeks-numerology-course']);
        $this->assertDatabaseHas('certificates', ['slug' => 'three-weeks-candle-magic-spell-course']);
    }
}
