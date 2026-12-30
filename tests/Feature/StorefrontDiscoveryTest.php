<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontDiscoveryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_renders_editorial_sections_without_product_listings(): void
    {
        \App\Models\Banner::create([
            'title' => 'Festive Sacred Crystals',
            'subtitle' => 'Second admin slide for auto carousel.',
            'badge_text' => 'Admin Highlight',
            'button_text' => 'View Gifts',
            'button_url' => '/gifting',
            'placement' => 'hero',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Sacred Crystals &amp; Intentional Luxury', false)
            ->assertSee('Festive Sacred Crystals')
            ->assertSee('By Category')
            ->assertDontSee('>By Meaning<', false)
            ->assertDontSee('>By Crystals<', false)
            ->assertDontSee('>Crystal Collection<', false)
            ->assertDontSee('class="transition">Shop by Meaning</a>', false)
            ->assertDontSee('>By Color<', false)
            ->assertDontSee('>Decor<', false)
            ->assertDontSee('>Jewellery<', false)
            ->assertDontSee('>Gifting<', false)
            ->assertSee('hero-dots')
            ->assertSee('Meet Our Founders')
            ->assertSee('Vippul Vasudeva')
            ->assertSee('images/newlogo.png')
            ->assertSee('images/thumbs/founders/ankita-600.jpg')
            ->assertSee('images/thumbs/founders/vippul-600.jpg')
            ->assertSee('width="300"', false)
            ->assertSee('height="300"', false)
            ->assertSee('mobile-app-nav')
            ->assertSee('Welcome to')
            ->assertSee('Client Reviews')
            ->assertSee('Certifications &amp; Standards', false)
            ->assertDontSee('DA-BRC-PYR-001');
    }

    public function test_shop_filters_and_ajax_search_suggestions_work(): void
    {
        $this->get('/shop?meaning=wealth-abundance')
            ->assertStatus(200)
            ->assertSee('Natural Pyrite Abundance Bracelet');

        $this->get('/shop?q=Amethyst')
            ->assertStatus(200)
            ->assertSee('Amethyst Serenity Geode Cluster');

        $this->get('/shop?color=purple')
            ->assertStatus(200)
            ->assertSee('Amethyst Serenity Geode Cluster');

        $this->getJson('/search/suggestions?q=Pyrite')
            ->assertStatus(200)
            ->assertJsonFragment(['name' => 'Natural Pyrite Abundance Bracelet']);
    }

    public function test_category_meaning_crystal_and_gifting_pages_render(): void
    {
        $this->get('/shop-by-category')->assertStatus(200)->assertSee('Crystal Bracelets');
        $this->get('/category/bracelets')->assertStatus(200)->assertSee('Natural Pyrite Abundance Bracelet');

        // Category page must strictly show products assigned to that category (not via matching meaning slug)
        $childCategory = \App\Models\Category::create([
            'name' => 'Child Crystals',
            'slug' => 'child-crystals',
            'is_active' => true,
        ]);
        $childMeaning = \App\Models\Meaning::create([
            'name' => 'Child Crystals',
            'slug' => 'child-crystals',
            'is_active' => true,
        ]);
        $otherCategory = \App\Models\Category::where('slug', '!=', 'child-crystals')->firstOrFail();
        $inCategoryProduct = \App\Models\Product::create([
            'category_id' => $childCategory->id,
            'name' => 'Sodalite Child Bracelet',
            'slug' => 'sodalite-child-bracelet',
            'sku' => 'TEST-CHILD-1',
            'price' => 900,
            'stock_quantity' => 10,
            'is_active' => true,
        ]);
        $meaningOnlyProduct = \App\Models\Product::create([
            'category_id' => $otherCategory->id,
            'name' => 'Sodalite Tumble Other Category',
            'slug' => 'sodalite-tumble-other-category',
            'sku' => 'TEST-OTHER-1',
            'price' => 399,
            'stock_quantity' => 10,
            'is_active' => true,
        ]);
        $meaningOnlyProduct->meanings()->attach($childMeaning->id);

        $this->get('/category/child-crystals')
            ->assertStatus(200)
            ->assertSee($inCategoryProduct->name)
            ->assertDontSee($meaningOnlyProduct->name);

        $this->get('/shop-by-meaning')->assertStatus(200)->assertSee('Wealth &amp; Abundance', false);
        $this->get('/meaning/wealth-abundance')->assertStatus(200)->assertSee('Natural Pyrite Abundance Bracelet');

        $this->get('/crystals')
            ->assertStatus(200)
            ->assertSee('Pyrite')
            ->assertSee('Amazonite')
            ->assertSee('Vasonite')
            ->assertSee('Earth / Air');
        $this->get('/crystals?element=Water')
            ->assertStatus(200)
            ->assertSee('Amazonite');
        $this->get('/crystal/pyrite')->assertStatus(200)->assertSee('Natural Pyrite Abundance Bracelet');

        $this->seed(\Database\Seeders\DivineAuraCatalogUpgradeSeeder::class);

        $this->get('/gifting')
            ->assertStatus(200)
            ->assertSee('Corporate &amp; Festive Hampers', false)
            ->assertSee('Crystal Bracelets &amp; Tumbles Gifting', false)
            ->assertSee('Green Aventurine Bracelet')
            ->assertSee('images/thumbs/products/bracelets/green-aventurine.jpg')
            ->assertSee('Rose Quartz Tumbles')
            ->assertDontSee('Meditating Brass &amp; Crystal Buddha Idol', false);

        $this->get('/gifting?type=tumbles')
            ->assertStatus(200)
            ->assertSee('Rose Quartz Tumbles')
            ->assertDontSee('Green Aventurine Bracelet');

        $this->get('/gifting/corporate-gifts')
            ->assertStatus(200)
            ->assertSee('Natural Pyrite Abundance Bracelet')
            ->assertSee('Green Aventurine Bracelet');
    }

    public function test_bulk_gifting_enquiry_saves_to_database(): void
    {
        $response = $this->post('/gifting/enquiry', [
            'name' => 'Aarav Mehta',
            'company_name' => 'Aurelia Studios',
            'email' => 'aarav@example.com',
            'phone' => '9876543210',
            'quantity' => 50,
            'budget' => '₹1,500 per box',
            'message' => 'Looking for Diwali corporate crystal hampers.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('enquiries', [
            'type' => 'bulk_gifting',
            'email' => 'aarav@example.com',
            'quantity' => 50,
        ]);
    }

    public function test_product_detail_and_quick_view_work(): void
    {
        $this->get('/product/natural-pyrite-abundance-bracelet')
            ->assertStatus(200)
            ->assertSee('Natural Pyrite Abundance Bracelet')
            ->assertSee('6mm Bead (Subtle)')
            ->assertSee('8mm Bead (Classic)');

        $this->getJson('/products/natural-pyrite-abundance-bracelet/quick-view')
            ->assertStatus(200)
            ->assertJsonFragment(['sku' => 'DA-BRC-PYR-001']);
    }

    public function test_header_by_category_syncs_strictly_with_active_categories_ignoring_stale_nav_items(): void
    {
        $staleRoot = \App\Models\NavigationItem::create([
            'title' => 'By Category',
            'slug' => 'by-category-stale-test',
            'url' => '/shop-by-category',
            'group_key' => 'category',
            'columns' => 5,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        \App\Models\NavigationItem::create([
            'parent_id' => $staleRoot->id,
            'title' => 'Stale Legacy Angels',
            'slug' => 'stale-legacy-angels',
            'url' => '/category/angels',
            'group_key' => 'category',
            'columns' => 1,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $activeCategory = \App\Models\Category::active()->whereNull('parent_id')->firstOrFail();

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('By Category')
            ->assertSee($activeCategory->name)
            ->assertDontSee('Stale Legacy Angels');
    }
}
