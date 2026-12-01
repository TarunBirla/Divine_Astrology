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
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Guidance Beyond')
            ->assertSee('Welcome to')
            ->assertSee('Our Vision')
            ->assertSee('Client Reviews')
            ->assertSee('Certifications &amp; Standards', false)
            ->assertSee('How to Choose a Crystal by Your Daily Intention')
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

        $this->getJson('/search/suggestions?q=Pyrite')
            ->assertStatus(200)
            ->assertJsonFragment(['name' => 'Natural Pyrite Abundance Bracelet']);
    }

    public function test_category_meaning_crystal_and_gifting_pages_render(): void
    {
        $this->get('/shop-by-category')->assertStatus(200)->assertSee('Crystal Bracelets');
        $this->get('/category/bracelets')->assertStatus(200)->assertSee('Natural Pyrite Abundance Bracelet');

        $this->get('/shop-by-meaning')->assertStatus(200)->assertSee('Wealth &amp; Abundance', false);
        $this->get('/meaning/wealth-abundance')->assertStatus(200)->assertSee('Natural Pyrite Abundance Bracelet');

        $this->get('/crystals')->assertStatus(200)->assertSee('Pyrite');
        $this->get('/crystal/pyrite')->assertStatus(200)->assertSee('Natural Pyrite Abundance Bracelet');

        $this->get('/gifting')->assertStatus(200)->assertSee('Corporate &amp; Festive Hampers', false);
        $this->get('/gifting/corporate-gifts')->assertStatus(200)->assertSee('Natural Pyrite Abundance Bracelet');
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
}
