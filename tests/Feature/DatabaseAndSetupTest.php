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
}
