<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Crystal;
use App\Models\Meaning;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseAndSetupTest extends TestCase
{
    use RefreshDatabase;

    private string $testLockPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->testLockPath = storage_path('app/test_installed.lock');
        @unlink($this->testLockPath);
        Config::set('divine.installation.lock_file', $this->testLockPath);
        Config::set('divine.installation.secret', 'super-secret-setup-token-123');
    }

    protected function tearDown(): void
    {
        @unlink($this->testLockPath);
        parent::tearDown();
    }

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

    public function test_setup_route_rejects_invalid_token_and_locks_after_success(): void
    {
        $this->get('/setup')
            ->assertStatus(200)
            ->assertSee('Divine Astrology Database Setup');

        $this->post('/setup/run', [
            'installation_secret' => 'wrong-token',
        ])
            ->assertStatus(200)
            ->assertSee('Invalid or unconfigured INSTALLATION_SECRET token.');

        $this->assertFileDoesNotExist($this->testLockPath);

        $this->post('/setup/run', [
            'installation_secret' => 'super-secret-setup-token-123',
            'admin_email' => 'owner@divineastrology.com',
            'admin_password' => 'OwnerPass@2026',
        ])
            ->assertStatus(200)
            ->assertSee('Installation Completed Successfully');

        $this->assertFileExists($this->testLockPath);
        $this->assertDatabaseHas('users', [
            'email' => 'owner@divineastrology.com',
            'is_admin' => 1,
        ]);

        // Once locked, /setup and /setup/run must become inaccessible (404)
        $this->get('/setup')->assertStatus(404);
        $this->post('/setup/run', ['installation_secret' => 'super-secret-setup-token-123'])->assertStatus(404);
    }
}
