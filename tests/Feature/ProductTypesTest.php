<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ProductTypesTest extends TestCase
{
    use RefreshDatabase;

    public function test_one_hit_product_types_sync_creates_tables_seeds_4_types_and_pdf_products_without_adding_categories(): void
    {
        $this->seed(DatabaseSeeder::class);
        $beforeCategoryCount = Category::withTrashed()->count();

        $this->get('/product-types-sync')
            ->assertStatus(200)
            ->assertSee('Product Types &amp; Catalogue Synced', false)
            ->assertSee('Crystals Bracelets')
            ->assertSee('Crystal Trees')
            ->assertSee('Rudraksh / Rudraksh Bracelets')
            ->assertSee('Crystal Stones');

        $this->assertTrue(Schema::hasTable('product_types'));
        $this->assertTrue(Schema::hasTable('product_type_product'));

        // Zero categories added or deleted by ProductTypeSeeder
        $this->assertSame($beforeCategoryCount, Category::withTrashed()->count());
        $this->assertSame(4, ProductType::count());

        // PDF products exist with valid physical image files
        foreach ([
            'sulemani-hakik-bracelet',
            'feroza-bracelet',
            'green-aventurine-tumble',
            'amethyst-cluster',
            'pyrite-cubic-cluster',
            'selenite-charging-plate',
            'selenite-tower-wand',
            'amethyst-healing-wand',
            'rose-quartz-healing-wand',
        ] as $slug) {
            $product = Product::with('primaryImage')->where('slug', $slug)->firstOrFail();
            $this->assertNotNull($product->primaryImage, "Missing image for {$slug}");
            $this->assertFileExists(public_path($product->primaryImage->image_path), "Missing physical image for {$slug}");
        }

        // Storefront Header, Footer, /product-types, and /product-type/{slug} render cleanly
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Product Types')
            ->assertSee('Crystals Bracelets')
            ->assertSee('Crystal Trees')
            ->assertSee('Rudraksh / Rudraksh Bracelets')
            ->assertSee('Crystal Stones');

        $this->get('/product-types')
            ->assertStatus(200)
            ->assertSee('Crystals Bracelets')
            ->assertSee('Crystal Stones');

        $this->get('/product-type/crystal-stones')
            ->assertStatus(200)
            ->assertSee('Green Aventurine Tumble');

        $this->get('/shop?product_type=crystals-bracelets')
            ->assertStatus(200)
            ->assertSee('Bracelet');
    }

    public function test_admin_can_add_edit_assign_products_and_delete_product_types(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();

        $this->actingAs($admin)->get('/admin')
            ->assertStatus(200)
            ->assertSee(route('admin.product-types.index'), false);

        $this->actingAs($admin)->get('/admin/product-types')
            ->assertStatus(200)
            ->assertSee('Crystals Bracelets');

        $p1 = Product::firstOrFail();
        $p2 = Product::where('id', '!=', $p1->id)->firstOrFail();

        // Create Product Type with selected products
        $this->actingAs($admin)->post('/admin/product-types', [
            'name' => 'Healing Pendulums',
            'description' => 'Curated brass and crystal dowsing pendulums.',
            'sort_order' => 5,
            'is_active' => 1,
            'products' => [$p1->id],
        ])->assertRedirect('/admin/product-types');

        $created = ProductType::where('slug', 'healing-pendulums')->firstOrFail();
        $this->assertSame([$p1->id], $created->products()->pluck('products.id')->all());

        // Header immediately reflects newly created Product Type
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Healing Pendulums');

        // Edit & update product selection
        $this->actingAs($admin)->put('/admin/product-types/' . $created->id, [
            'name' => 'Healing Pendulums & Wands',
            'description' => 'Updated description.',
            'sort_order' => 6,
            'is_active' => 1,
            'products' => [$p1->id, $p2->id],
        ])->assertRedirect('/admin/product-types');

        $created->refresh();
        $this->assertSame('Healing Pendulums & Wands', $created->name);
        $this->assertCount(2, $created->products()->get());

        // Delete Product Type
        $this->actingAs($admin)->delete('/admin/product-types/' . $created->id)
            ->assertRedirect('/admin/product-types');

        $this->assertSoftDeleted('product_types', ['id' => $created->id]);
    }
}
