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
            ->assertSee('nav-dropdown-wrap')
            ->assertSee('A space to reconnect')
            ->assertSee('Our Mission')
            ->assertSee('Our Vision');
        $this->get('/ritual')
            ->assertStatus(200)
            ->assertSee('How to wear or place your Crystals')
            ->assertSee('Follow this simple ritual to cleanse, energize, and set your intention before wearing or placing your crystal.')
            ->assertSee('Cleanse')
            ->assertSee('Purify')
            ->assertSee('Set Your Intention')
            ->assertSee('Wear &amp; Commit', false)
            ->assertSee('Keep Your Note Safe');

        $this->get('/faq')
            ->assertStatus(200)
            ->assertSee('Frequently Asked Questions')
            ->assertSee('Are Crystal ऊर्जा crystals and Rudraksha 100% natural and genuine?')
            ->assertSee('What should I do if I receive a damaged, broken, or incorrect item?')
            ->assertDontSee('Divine Aura')
            ->assertDontSee('Section 3:');
        $this->get('/privacy-policy')
            ->assertStatus(200)
            ->assertSee('Privacy Policy')
            ->assertSee('Grievance Redressal')
            ->assertSee('Grievance Officer, Crystal ऊर्जा')
            ->assertDontSee('Divine Aura')
            ->assertDontSee('Section 2:');
        $this->get('/terms-and-conditions')
            ->assertStatus(200)
            ->assertSee('Terms and Conditions')
            ->assertSee('Introduction &amp; Acceptance', false)
            ->assertSee('Spiritual Wellness Disclaimer')
            ->assertSee('support@crystalurja.in')
            ->assertDontSee('Divine Aura')
            ->assertDontSee('Section 1:');
        $this->get('/shipping-policy')
            ->assertStatus(200)
            ->assertSee('Shipping Policy')
            ->assertSee('Shipping Charges')
            ->assertSee('FREE Standard Shipping')
            ->assertSee('1,499')
            ->assertDontSee('Divine Aura')
            ->assertDontSee('Section 4:');
        $this->get('/return-and-refund-policy')
            ->assertStatus(200)
            ->assertSee('Return and Refund Policy')
            ->assertSee('Mandatory Reporting Window')
            ->assertSee('support@crystalurja.in')
            ->assertDontSee('Divine Aura')
            ->assertDontSee('Section 5:');

        $this->get('/contact-us')
            ->assertStatus(200)
            ->assertSee('Contact Crystal ऊर्जा')
            ->assertDontSee('Install Crystal ऊर्जा App')
            ->assertSee('919315695557')
            ->assertSee('support@crystalurja.in')
            ->assertSee('da-page-loader')
            ->assertSee('da-scroll-top-btn')
            ->assertSee('floating-right-dock')
            ->assertSee('floating-pwa-btn')
            ->assertSee('AI Assistant')
            ->assertSee('40 Min Astrology')
            ->assertSee('10 Min Crystal')
            ->assertDontSee('Book Consultation (50 Min)')
            ->assertDontSee('Step 1 of 2 &bull; Date &amp; Slot', false)
            ->assertDontSee('Find Right Crystal')
            ->assertSee('manifest.webmanifest');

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
            ->assertSee('/product-types')
            ->assertSee('/ritual')
            ->assertSee('natural-pyrite-abundance-bracelet');

        $this->get('/robots.txt')
            ->assertStatus(200)
            ->assertSee('Disallow: /admin')
            ->assertSee('Disallow: /setup')
            ->assertSee('User-agent: OAI-SearchBot')
            ->assertSee('User-agent: GPTBot')
            ->assertSee('User-agent: Google-Extended')
            ->assertSee('User-agent: PerplexityBot')
            ->assertSee('User-agent: ClaudeBot')
            ->assertSee('User-agent: Bingbot')
            ->assertSee('Sitemap:');

        $this->get('/llms.txt')
            ->assertStatus(200)
            ->assertSee('# Crystal ऊर्जा')
            ->assertSee('Ankita Garg')
            ->assertSee('Vippul Vasudeva')
            ->assertSee('/llms-full.txt');

        $this->get('/llms-full.txt')
            ->assertStatus(200)
            ->assertSee('## Active Categories')
            ->assertSee('## Featured Active Products');

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('max-image-preview:large', false)
            ->assertSee('hreflang="en-in"', false)
            ->assertSee('llms.txt', false)
            ->assertSee('"@type":"Person"', false)
            ->assertSee('"@type":"FAQPage"', false);

        $this->get('/ritual')
            ->assertStatus(200)
            ->assertSee('How to wear or place your Crystals')
            ->assertSee('Follow this simple ritual to cleanse, energize, and set your intention before wearing or placing your crystal.')
            ->assertSee('Cleanse')
            ->assertSee('Purify')
            ->assertSee('Set Your Intention')
            ->assertSee('Wear &amp; Commit', false)
            ->assertSee('Keep Your Note Safe');

        $this->get('/faq')
            ->assertStatus(200)
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('"@type":"BreadcrumbList"', false);

        $this->get('/about-us')
            ->assertStatus(200)
            ->assertSee('"@type":"AboutPage"', false);
    }

    public function test_consultation_booking_page_renders_and_saves_request(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('da-consultation-popup')
            ->assertSee('crystal-consultation-popup-sm.jpg')
            ->assertSee(route('booking.create', ['plan' => 'crystal_10']), false);

        $this->get('/book?plan=crystal_10')
            ->assertStatus(200)
            ->assertDontSee('da-consultation-popup')
            ->assertSee('initialPlan:')
            ->assertSee('crystal_10');

        $this->get('/book')
            ->assertStatus(200)
            ->assertDontSee('da-consultation-popup')
            ->assertDontSee('A moment, just for you')
            ->assertDontSee('50 Min')
            ->assertDontSee('50-minute')
            ->assertSee('Book Your Consultation')
            ->assertSee('40 Min')
            ->assertSee('1,100')
            ->assertSee('Crystal Consultation')
            ->assertSee('10 Min')
            ->assertSee('250')
            ->assertSee('animations.css')
            ->assertSee('animations.js');

        $this->post('/book', [
            'consultation_plan' => 'personal_40',
            'practice' => 'Tarot Guidance',
            'preferred_date' => now()->addDays(3)->format('Y-m-d'),
            'preferred_time' => 'Evening',
            'name' => 'Aarti Kulkarni',
            'email' => 'aarti@example.com',
            'phone' => '9876512345',
            'message' => 'Career clarity and intention guidance.',
            'consent' => '1',
        ])->assertRedirect('/book');

        $this->post('/book', [
            'consultation_plan' => 'crystal_10',
            'practice' => 'Crystal Consultation',
            'preferred_date' => now()->addDays(4)->format('Y-m-d'),
            'preferred_time' => 'Morning',
            'name' => 'Riya Kapoor',
            'email' => 'riya@example.com',
            'phone' => '9876598765',
            'consent' => '1',
        ])->assertRedirect('/book');

        $this->assertDatabaseHas('enquiries', [
            'type' => 'booking',
            'email' => 'riya@example.com',
            'practice' => 'Crystal Consultation',
            'consultation_price' => 250.00,
        ]);

        $this->assertDatabaseHas('enquiries', [
            'type' => 'booking',
            'email' => 'aarti@example.com',
            'practice' => 'Tarot Guidance',
            'preferred_time' => 'Evening',
            'subject' => 'Appointment Request: Tarot Guidance',
        ]);

        $admin = \App\Models\User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();

        $this->actingAs($admin)->get('/admin/bookings')
            ->assertStatus(200)
            ->assertSee('Aarti Kulkarni')
            ->assertSee('Tarot Guidance')
            ->assertSee('Evening');

        $this->actingAs($admin)->get('/admin')
            ->assertStatus(200)
            ->assertSee('Recent Consultation Bookings')
            ->assertSee('Aarti Kulkarni');

        $booking = \App\Models\Enquiry::where('email', 'aarti@example.com')->firstOrFail();
        $this->actingAs($admin)->patch("/admin/bookings/{$booking->id}", [
            'status' => 'resolved',
            'admin_notes' => 'Confirmed for 6:00 PM IST.',
        ])->assertRedirect();

        $this->assertDatabaseHas('enquiries', [
            'id' => $booking->id,
            'status' => 'resolved',
            'admin_notes' => 'Confirmed for 6:00 PM IST.',
        ]);

        // Razorpay consultation order & signature verification on /book
        config([
            'divine.razorpay.enabled' => true,
            'divine.razorpay.mode' => 'demo',
            'divine.razorpay.key_id' => 'rzp_test_CrystalUrjaDemo',
            'divine.razorpay.key_secret' => 'demo_secret_key_for_local_testing',
        ]);

        $orderRes = $this->postJson('/book/razorpay/order', [
            'consultation_plan' => 'crystal_10',
        ])->assertStatus(200)->assertJson([
            'ok' => true,
            'amount' => 25000,
            'currency' => 'INR',
            'is_demo' => true,
        ]);

        $orderJson = $orderRes->json();

        // Invalid signature rejected
        $this->postJson('/book/razorpay/verify', [
            'consultation_plan' => 'crystal_10',
            'name' => 'Kavya Sharma',
            'email' => 'kavya@example.com',
            'phone' => '9876541230',
            'consent' => '1',
            'razorpay_order_id' => $orderJson['order_id'],
            'razorpay_payment_id' => $orderJson['demo_payment_id'],
            'razorpay_signature' => 'invalid_signature',
        ])->assertStatus(422)->assertJson(['ok' => false]);

        // Valid signature creates paid & confirmed consultation booking
        $this->postJson('/book/razorpay/verify', [
            'consultation_plan' => 'crystal_10',
            'practice' => 'Crystal Consultation',
            'name' => 'Kavya Sharma',
            'email' => 'kavya@example.com',
            'phone' => '9876541230',
            'message' => 'Looking for wealth crystal advice.',
            'consent' => '1',
            'razorpay_order_id' => $orderJson['order_id'],
            'razorpay_payment_id' => $orderJson['demo_payment_id'],
            'razorpay_signature' => $orderJson['demo_signature'],
        ])->assertStatus(200)->assertJson([
            'ok' => true,
            'payment_reference' => $orderJson['demo_payment_id'],
        ]);

        $this->assertDatabaseHas('enquiries', [
            'type' => 'booking',
            'email' => 'kavya@example.com',
            'practice' => 'Crystal Consultation',
            'consultation_price' => 250.00,
            'payment_reference' => $orderJson['demo_payment_id'],
            'payment_status' => 'paid',
            'status' => 'confirmed',
        ]);

        $this->actingAs($admin)->get('/admin/bookings')
            ->assertStatus(200)
            ->assertSee('Kavya Sharma')
            ->assertSee($orderJson['demo_payment_id'])
            ->assertSee('Paid ₹250');
    }

    public function test_certificates_and_gallery_pages_and_admin_management_work(): void
    {
        $this->get('/certificates')
            ->assertStatus(200)
            ->assertSee('Professional Diploma in Lal Kitab Astrology')
            ->assertSee('AVV_LK_1047')
            ->assertSee('Professional Diploma in Crystal Healing')
            ->assertSee('AVV_CH_1576')
            ->assertSee('Selenite Bracelet Identification Certificate')
            ->assertSee('H.R.C. Research Center')
            ->assertSee('HRCB0330552')
            ->assertSee('MYASTRO 297')
            ->assertSee('Vedic Astrology Basic to Pro Weekend Course')
            ->assertSee('Five Weekends Pendulum Dowsing &amp; Magical Herb Course', false)
            ->assertSee('Three Weeks Numerology Course')
            ->assertSee('Three Weeks Candle Magic Spell Course');

        $this->get('/gallery')
            ->assertStatus(200)
            ->assertSee('10 Curated Frames')
            ->assertSee('Amethyst Geode')
            ->assertSee('Crystal, Chakra &amp; Element Reference Chart', false);

        $admin = \App\Models\User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();

        $this->actingAs($admin)->post('/admin/certificates', [
            'title' => 'Master Reiki Practitioner Diploma',
            'conferred_title' => 'Reiki Healer',
            'recipient_name' => 'Ankita Garg',
            'issuing_institute' => 'Academy Of Vedic Vidya',
            'student_id' => 'AVV_RK_2001',
            'issued_date' => '01 Dec 2026',
            'is_active' => 1,
        ])->assertRedirect('/admin/certificates');

        $this->assertDatabaseHas('certificates', ['student_id' => 'AVV_RK_2001']);
    }

    public function test_ai_assistant_chat_can_book_consultation_for_admin(): void
    {
        $response = $this->postJson('/ai-assistant/book', [
            'practice' => 'Crystal Consultation',
            'preferred_date' => now()->addDays(4)->format('Y-m-d'),
            'preferred_time' => 'Morning',
            'name' => 'Devika Malhotra',
            'email' => 'devika@example.com',
            'phone' => '9822334455',
            'message' => 'Booked via AI assistant widget.',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('ok', true)
            ->assertJsonPath('booking.practice', 'Crystal Consultation');

        $this->assertDatabaseHas('enquiries', [
            'type' => 'booking',
            'email' => 'devika@example.com',
            'practice' => 'Crystal Consultation',
            'preferred_time' => 'Morning',
        ]);
    }

    public function test_homepage_shows_top_4_dynamic_faqs_from_faq_cms_page(): void
    {
        $faqPage = \App\Models\Page::where('slug', 'faq')->firstOrFail();
        $faqPage->update([
            'content' => <<<'HTML'
<h3>Top Questions</h3>
<h4>Dynamic Question One?</h4>
<p>Dynamic Answer One.</p>
<h4>Dynamic Question Two?</h4>
<p>Dynamic Answer Two.</p>
<h4>Dynamic Question Three?</h4>
<p>Dynamic Answer Three.</p>
<h4>Dynamic Question Four?</h4>
<p>Dynamic Answer Four.</p>
<h3>More Questions</h3>
<h4>Dynamic Question Five?</h4>
<p>Dynamic Answer Five should only appear on full FAQ page.</p>
HTML,
        ]);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Dynamic Question One?')
            ->assertSee('Dynamic Question Two?')
            ->assertSee('Dynamic Question Three?')
            ->assertSee('Dynamic Question Four?')
            ->assertDontSee('Dynamic Question Five?')
            ->assertSee('View All Questions');

        $this->get('/ritual')
            ->assertStatus(200)
            ->assertSee('How to wear or place your Crystals')
            ->assertSee('Follow this simple ritual to cleanse, energize, and set your intention before wearing or placing your crystal.')
            ->assertSee('Cleanse')
            ->assertSee('Purify')
            ->assertSee('Set Your Intention')
            ->assertSee('Wear &amp; Commit', false)
            ->assertSee('Keep Your Note Safe');

        $this->get('/faq')
            ->assertStatus(200)
            ->assertSee('Dynamic Question One?')
            ->assertSee('Dynamic Question Five?');
    }
}
