<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CmsAndSeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_cms_pages_and_contact_form_work(): void
    {
        $this->get('/about-us')
            ->assertStatus(200)
            ->assertSee('A space to reconnect')
            ->assertSee('Our Mission')
            ->assertSee('Our Vision');
        $this->get('/faq')->assertStatus(200)->assertSee('Frequently Asked Questions');
        $this->get('/privacy-policy')->assertStatus(200)->assertSee('Privacy Policy');
        $this->get('/terms-and-conditions')->assertStatus(200)->assertSee('Terms and Conditions');
        $this->get('/shipping-policy')->assertStatus(200)->assertSee('Shipping Policy');
        $this->get('/return-and-refund-policy')->assertStatus(200)->assertSee('Return and Refund Policy');

        $this->get('/contact-us')->assertStatus(200)->assertSee('Contact Divine Astrology');

        $this->post('/contact-us', [
            'name' => 'Kavita Joshi',
            'email' => 'kavita@example.com',
            'phone' => '9811223344',
            'subject' => 'Bracelet Sizing Help',
            'message' => 'Could you advise on 6mm vs 8mm bead size?',
        ])->assertRedirect();

        $this->assertDatabaseHas('enquiries', [
            'type' => 'contact',
            'email' => 'kavita@example.com',
            'subject' => 'Bracelet Sizing Help',
        ]);
    }

    public function test_blog_listing_and_article_detail_render(): void
    {
        $this->get('/blog')
            ->assertStatus(200)
            ->assertSee('How to Choose a Crystal by Your Daily Intention');

        $this->get('/blog/how-to-choose-crystal-by-your-daily-intention')
            ->assertStatus(200)
            ->assertSee('How to Choose a Crystal by Your Daily Intention');
    }

    public function test_customer_can_submit_product_review_and_product_has_json_ld(): void
    {
        $product = Product::where('sku', 'DA-BRC-PYR-001')->firstOrFail();

        $this->get(route('product.show', $product->slug))
            ->assertStatus(200)
            ->assertSee('application/ld+json', false)
            ->assertSee('DA-BRC-PYR-001');

        $this->post(route('product.reviews.store', $product), [
            'reviewer_name' => 'Siddharth',
            'rating' => 5,
            'title' => 'Beautiful finish',
            'comment' => 'Feels solid and thoughtfully packaged.',
        ])->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'reviewer_name' => 'Siddharth',
            'is_approved' => 0,
        ]);
    }

    public function test_sitemap_and_robots_render_valid_seo_output(): void
    {
        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('<urlset', false)
            ->assertSee('natural-pyrite-abundance-bracelet');

        $this->get('/robots.txt')
            ->assertStatus(200)
            ->assertSee('Disallow: /admin')
            ->assertSee('Disallow: /setup')
            ->assertSee('Sitemap:');
    }

    public function test_consultation_booking_page_renders_and_saves_request(): void
    {
        $this->get('/book')
            ->assertStatus(200)
            ->assertSee('A moment, just for you')
            ->assertSee('Numerology Reading')
            ->assertSee('animations.css')
            ->assertSee('animations.js');

        $this->post('/book', [
            'practice' => 'Tarot Guidance',
            'preferred_date' => now()->addDays(3)->format('Y-m-d'),
            'preferred_time' => 'Evening',
            'name' => 'Aarti Kulkarni',
            'email' => 'aarti@example.com',
            'phone' => '9876512345',
            'message' => 'Career clarity and intention guidance.',
            'consent' => '1',
        ])->assertRedirect('/book');

        $this->assertDatabaseHas('enquiries', [
            'type' => 'booking',
            'email' => 'aarti@example.com',
            'subject' => 'Appointment Request: Tarot Guidance',
        ]);
    }
}
