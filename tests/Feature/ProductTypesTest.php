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

    public function test_product_types_sync_after_catalog_reset_keeps_6_categories_strict(): void
    {
        $this->get('/catalog-reset')->assertStatus(200);
        $this->get('/product-types-sync')->assertStatus(200);

        $this->assertSame(6, Category::count());
        $this->assertSame(4, ProductType::count());

        // Off-category items live under Product Types only (null category & zero curated meanings)
        foreach ([
            '7-chakra-crystal-tree',
            'sulemani-hakik-bracelet',
            'feroza-bracelet',
            'selenite-charging-plate',
            'selenite-crystal-stone',
            'panch-mukhi-rudraksha-bracelet',
            'panch-mukhi-natural-rudraksha',
        ] as $slug) {
            $product = Product::with('meanings')->where('slug', $slug)->firstOrFail();
            $this->assertNull($product->category_id, "{$slug} must not belong to a category");
            $this->assertCount(0, $product->meanings, "{$slug} must not have category meanings");
        }

        $braceletsType = ProductType::where('slug', 'crystals-bracelets')->firstOrFail();
        $stonesType = ProductType::where('slug', 'crystal-stones')->firstOrFail();

        $this->assertTrue($braceletsType->products()->where('slug', 'sulemani-hakik-bracelet')->exists());
        $this->assertTrue($braceletsType->products()->where('slug', 'feroza-bracelet')->exists());
        $this->assertTrue($stonesType->products()->where('slug', 'selenite-charging-plate')->exists());

        foreach ([
            'pink-kunzite-tumble',
            'blue-apatite-tumble',
            'petrified-wood-tumble',
            'lepidolite-tumble',
            'vasonite-tumble',
            'prehnite-tumble',
            'black-tourmaline-tumble',
            'smoky-quartz-tumble',
        ] as $tumbleSlug) {
            $this->assertTrue($stonesType->products()->where('slug', $tumbleSlug)->exists(), "{$tumbleSlug} missing from crystal-stones");
        }

        $this->get('/shop?product_type=crystals-bracelets&q=Sulemani')
            ->assertStatus(200)
            ->assertSee('Sulemani Hakik Bracelet');

        $this->get('/shop?product_type=crystal-stones&q=Selenite')
            ->assertStatus(200)
            ->assertSee('Selenite Charging Plate');

        $this->get('/category/health-and-wellness-crystals')
            ->assertStatus(200)
            ->assertDontSee('Sulemani Hakik Bracelet')
            ->assertDontSee('Feroza Bracelet')
            ->assertDontSee('Selenite');

        $this->get('/category/protection-crystals')
            ->assertStatus(200)
            ->assertDontSee('Amethyst Bracelet')
            ->assertDontSee('Selenite')
            ->assertDontSee('7 Chakra');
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
