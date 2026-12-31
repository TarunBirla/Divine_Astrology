<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PhaseNineEnhancementsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_customer_can_cancel_own_pending_order_and_stock_restores(): void
    {
        $product = Product::where('sku', 'DA-PND-RSQ-002')->firstOrFail();
        $initialStock = $product->stock_quantity;

        $customer = User::create([
            'name' => 'Devika Rao',
            'email' => 'devika@example.com',
            'phone' => '9876543211',
            'password' => Hash::make('Password@123'),
            'is_admin' => false,
            'is_active' => true,
        ]);

        $this->actingAs($customer)->postJson('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertStatus(200);

        $this->actingAs($customer)->post('/checkout', [
            'customer_name' => 'Devika Rao',
            'customer_email' => 'devika@example.com',
            'customer_phone' => '9876543211',
            'shipping_address_line_1' => '88 Sanctuary Lane',
            'shipping_city' => 'Jaipur',
            'shipping_state' => 'Rajasthan',
            'shipping_postal_code' => '302001',
            'shipping_country' => 'India',
            'payment_method' => 'manual_upi',
            'transaction_reference' => 'UTR4455667788',
        ])->assertRedirect();

        $order = Order::where('user_id', $customer->id)->firstOrFail();
        $this->assertSame($initialStock - 2, $product->fresh()->stock_quantity);

        $this->actingAs($customer)
            ->post("/my-orders/{$order->order_number}/cancel")
            ->assertRedirect();

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame($initialStock, $product->fresh()->stock_quantity);

        // Cannot cancel once shipped
        $order->update(['status' => 'shipped']);
        $this->actingAs($customer)
            ->post("/my-orders/{$order->order_number}/cancel")
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertSame('shipped', $order->fresh()->status);
    }

    public function test_admin_can_manage_shipping_methods(): void
    {
        $admin = User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();

        $this->actingAs($admin)->get('/admin/shipping')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/shipping/create')->assertStatus(200);

        $this->actingAs($admin)->post('/admin/shipping', [
            'name' => 'Same Day Jaipur',
            'cost' => 149,
            'free_above_amount' => 2499,
            'estimated_days' => 'Same day',
            'is_active' => 1,
        ])->assertRedirect('/admin/shipping');

        $this->assertDatabaseHas('shipping_methods', ['code' => 'same_day_jaipur']);
    }

    public function test_cod_hidden_ai_slot_contrast_enquiries_hidden_and_admin_tables_use_icons(): void
    {
        $product = Product::where('sku', 'DA-PND-RSQ-002')->firstOrFail();

        // COD removed from /checkout & validation
        $this->postJson('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertStatus(200);

        $this->get('/checkout')
            ->assertStatus(200)
            ->assertDontSee('Cash on Delivery')
            ->assertDontSee('Manual UPI Transfer')
            ->assertDontSee('Manual Bank Transfer')
            ->assertSee('Razorpay Instant Checkout');

        $this->post('/checkout', [
            'customer_name' => 'Test User',
            'customer_email' => 'test-cod@example.com',
            'customer_phone' => '9876543210',
            'shipping_address_line_1' => '12 Main Rd',
            'shipping_city' => 'Mumbai',
            'shipping_state' => 'Maharashtra',
            'shipping_postal_code' => '400001',
            'shipping_country' => 'India',
            'payment_method' => 'cod',
        ])->assertSessionHasErrors('payment_method');

        // AI Assistant slot pill contrast class present
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('ai-slot-pill is-selected', false);

        // Enquiries removed from Admin sidebar + Gallery & Bookings & Products render proper tables + icon actions
        $admin = User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();
        // Removed /admin/enquiries, /admin/meanings, and /admin/crystals from Admin sidebar & routes
        $this->actingAs($admin)->get('/admin')
            ->assertStatus(200)
            ->assertDontSee('/admin/enquiries', false)
            ->assertDontSee('/admin/meanings', false)
            ->assertDontSee('/admin/crystals', false);

        $this->actingAs($admin)->get('/admin/meanings')->assertStatus(404);
        $this->actingAs($admin)->get('/admin/crystals')->assertStatus(404);

        $this->actingAs($admin)->get('/admin/products/create')
            ->assertStatus(200)
            ->assertDontSee('name="meanings[]"', false)
            ->assertDontSee('name="crystals[]"', false);

        // Submit a consultation booking so /admin/bookings has at least one row
        $this->post('/book', [
            'name' => 'Meera Joshi',
            'email' => 'meera@example.com',
            'phone' => '9876543219',
            'practice' => 'Tarot Guidance',
            'preferred_date' => now()->addDays(2)->format('Y-m-d'),
            'preferred_time' => 'Morning',
            'consent' => '1',
        ])->assertRedirect('/book');

        foreach (['/admin/gallery', '/admin/bookings', '/admin/products', '/admin/orders'] as $adminUrl) {
            $this->actingAs($admin)->get($adminUrl)
                ->assertStatus(200)
                ->assertSee('<table', false);
        }

        foreach (['/admin/bookings', '/admin/products', '/admin/categories'] as $adminUrlWithRows) {
            $this->actingAs($admin)->get($adminUrlWithRows)
                ->assertStatus(200)
                ->assertSee('admin-icon-btn', false);
        }

        // Categories & gifting render linked product names instead of numeric IDs/counts only
        $pyrite = Product::where('sku', 'DA-BRC-PYR-001')->firstOrFail();
        $limitedPyriteName = \Illuminate\Support\Str::limit($pyrite->name, 28);
        foreach (['/admin/categories', '/admin/gifting'] as $catalogAdminUrl) {
            $this->actingAs($admin)->get($catalogAdminUrl)
                ->assertStatus(200)
                ->assertSee($limitedPyriteName);
        }
    }

    public function test_divine_aura_rebrand_founders_register_phone_slots_emails_and_stock_validation(): void
    {
        \Illuminate\Support\Facades\Mail::fake();

        // 1. Header hides By Color / Decor / Jewellery & uses Crystal ऊर्जा + newlogo.png + Founders Grid
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Crystal ऊर्जा')
            ->assertSee('newlogo.png')
            ->assertSee('logo-icon.png')
            ->assertDontSee('Step 1 of 2 &bull; Date &amp; Slot', false)
            ->assertDontSee('UPI / Transaction Ref (Optional)')
            ->assertDontSee('Find Right Crystal')
            ->assertSee('Vippul Vasudeva')
            ->assertSee('Founder &amp; Crystal Wellness Specialist', false)
            ->assertDontSee('>By Color<', false)
            ->assertDontSee('>Decor<', false)
            ->assertDontSee('>Jewellery<', false)
            ->assertDontSee('>By Meaning<', false)
            ->assertDontSee('>By Crystals<', false)
            ->assertDontSee('>Crystal Collection<', false)
            ->assertDontSee('class="transition">Shop by Meaning</a>', false);

        $this->get('/about-us')
            ->assertStatus(200)
            ->assertSee('Ankita Garg')
            ->assertSee('Vippul Vasudeva')
            ->assertSee('Co-Founder &amp; CEO', false);

        $this->get('/certificates')
            ->assertStatus(200)
            ->assertSee('Certificate of Authenticity')
            ->assertSee('Natural Crystal &amp; Gemstone Identification Report', false);

        // 2. Phone is required on /register
        $this->post('/register', [
            'name' => 'No Phone User',
            'email' => 'nophone@example.com',
            'phone' => '',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])->assertSessionHasErrors('phone');

        $this->post('/register', [
            'name' => 'Phone User',
            'email' => 'withphone@example.com',
            'phone' => '9876543210',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])->assertRedirect('/my-account');

        // 3. Consultation Booking works cleanly without Date, Slot, or Manual UPI section
        $this->get('/book')
            ->assertStatus(200)
            ->assertDontSee('Preferred Date')
            ->assertDontSee('Available Time Slots (IST)')
            ->assertDontSee('Manual UPI / Bank Payment')
            ->assertDontSee('UPI / Transaction Reference (Optional)');

        $this->post('/book', [
            'consultation_plan' => 'personal_40',
            'name' => 'Ananya Mehta',
            'email' => 'ananya@example.com',
            'phone' => '9811122233',
            'consent' => '1',
        ])->assertRedirect('/book');

        $this->assertDatabaseHas('enquiries', [
            'type' => 'booking',
            'email' => 'ananya@example.com',
            'consultation_price' => 1100.00,
        ]);
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\BookingNotificationMail::class, 2);
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\BookingNotificationMail::class, function ($mail) {
            return $mail->hasTo('vippul.vasudeva@crystalurja.in')
                && $mail->hasTo('ankita.garg@crystalurja.in');
        });

        // 4. Footer Newsletter shows in Admin /admin/subscribers
        $this->post('/newsletter/subscribe', ['email' => 'circle@example.com'])->assertRedirect();
        $admin = User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();
        $this->actingAs($admin)->get('/admin/subscribers?q=circle')
            ->assertStatus(200)
            ->assertSee('circle@example.com');

        // 5. Checkout removes Delivery Method section, checks stock strictly, and sends Customer + Admin Stock emails
        $product = Product::where('sku', 'DA-PND-RSQ-002')->firstOrFail();
        $product->update(['stock_quantity' => 3]);

        $this->postJson('/cart/add', ['product_id' => $product->id, 'quantity' => 2])->assertStatus(200);
        $this->get('/checkout')
            ->assertStatus(200)
            ->assertDontSee('Delivery Method')
            ->assertSee('3 in stock');

        // Simulate stock dropping below cart quantity before checkout POST
        $product->update(['stock_quantity' => 1]);
        $this->post('/checkout', [
            'customer_name' => 'Stock Tester',
            'customer_email' => 'stocktester@example.com',
            'customer_phone' => '9876500000',
            'shipping_address_line_1' => '11 Crystal Street',
            'shipping_city' => 'Pune',
            'shipping_state' => 'Maharashtra',
            'shipping_postal_code' => '411001',
            'shipping_country' => 'India',
            'payment_method' => 'manual_upi',
        ])->assertSessionHasErrors('cart');

        // Restore enough stock & verify emails with remaining stock alert
        $product->update(['stock_quantity' => 5]);
        $this->post('/checkout', [
            'customer_name' => 'Stock Tester',
            'customer_email' => 'stocktester@example.com',
            'customer_phone' => '9876500000',
            'shipping_address_line_1' => '11 Crystal Street',
            'shipping_city' => 'Pune',
            'shipping_state' => 'Maharashtra',
            'shipping_postal_code' => '411001',
            'shipping_country' => 'India',
            'payment_method' => 'manual_upi',
        ])->assertRedirect();

        $this->assertSame(3, $product->fresh()->stock_quantity);
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\OrderCustomerConfirmationMail::class);
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\OrderAdminStockAlertMail::class, function ($mail) {
            return $mail->stockReport[0]['remaining_stock'] === 3
                && $mail->hasTo('vippul.vasudeva@crystalurja.in')
                && $mail->hasTo('ankita.garg@crystalurja.in');
        });
    }

    public function test_security_hardening_and_astrology_crystal_seo_schemas(): void
    {
        // 1. Security headers + CSP + Permissions Policy
        $home = $this->get('/');
        $home->assertStatus(200)
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-XSS-Protection', '1; mode=block')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin-allow-popups')
            ->assertHeader('Content-Security-Policy');
        $this->assertStringContainsString('https://checkout.razorpay.com', (string) $home->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString('https://api.razorpay.com', (string) $home->headers->get('Content-Security-Policy'));

        // 2. Astrology & Crystals SEO Metadata & JSON-LD Schemas
        $home->assertSee('application/ld+json', false)
            ->assertSee('"@type":"Store"', false)
            ->assertSee('"@type":"WebSite"', false)
            ->assertSee('meta name="keywords"', false)
            ->assertSee('twitter:card');

        $this->get('/crystal/pyrite')
            ->assertStatus(200)
            ->assertSee('Pyrite Crystal Meaning')
            ->assertSee('"@type":"DefinedTerm"', false);

        $this->get('/book')
            ->assertStatus(200)
            ->assertSee('"@type":"Service"', false);

        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertSee('/book');

        // 3. Inactive users are blocked from Customer & Admin login/routes
        $suspendedUser = User::create([
            'name' => 'Suspended User',
            'email' => 'suspended@example.com',
            'phone' => '9876543299',
            'password' => Hash::make('Password@123'),
            'is_admin' => true,
            'is_active' => false,
        ]);

        $this->post('/admin/login', [
            'email' => 'suspended@example.com',
            'password' => 'Password@123',
        ])->assertSessionHasErrors('email');

        $this->actingAs($suspendedUser)->get('/admin')->assertStatus(403);

        // 4. Stored XSS payload in booking quick-view is safely base64-encoded (not raw JS/HTML in onclick)
        $this->post('/book', [
            'preferred_date' => now()->addDays(4)->format('Y-m-d'),
            'name' => 'Test" onclick="alert(1)',
            'email' => 'xss@example.com',
            'phone' => '9876543211',
            'message' => '<script>alert(1)</script>',
            'consent' => '1',
        ])->assertRedirect('/book');

        $admin = User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();
        $this->actingAs($admin)->get('/admin/bookings')
            ->assertStatus(200)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('data-aqv=', false);
    }

    public function test_all_storefront_pages_meet_100_percent_seo_meta_heading_and_image_standards(): void
    {
        $routes = ['/', '/about-us', '/shop', '/book', '/certificates', '/gallery', '/crystals', '/crystal/pyrite'];

        foreach ($routes as $url) {
            $html = $this->get($url)->assertStatus(200)->getContent();

            // Exactly one <h1> heading per page
            $h1Count = preg_match_all('/<h1\b/i', $html);
            $this->assertSame(1, $h1Count, "Expected exactly 1 <h1> on {$url}, found {$h1Count}");

            // Title length <= 58 chars
            $this->assertTrue((bool) preg_match('/<title>(.*?)<\/title>/si', $html, $tm), "Missing <title> on {$url}");
            $titleText = html_entity_decode(trim($tm[1]), ENT_QUOTES, 'UTF-8');
            $this->assertLessThanOrEqual(58, mb_strlen($titleText, 'UTF-8'), "Title too long on {$url}: {$titleText}");

            // Meta description length <= 150 chars
            $this->assertTrue((bool) preg_match('/<meta\s+name="description"\s+content="([^"]*)"/i', $html, $dm), "Missing meta description on {$url}");
            $descText = html_entity_decode(trim($dm[1]), ENT_QUOTES, 'UTF-8');
            $this->assertLessThanOrEqual(150, mb_strlen($descText, 'UTF-8'), "Meta description too long on {$url}: {$descText}");

            // Every rendered <img> tag has explicit width & height attributes
            preg_match_all('/<img\b[^>]*>/i', $html, $imgMatches);
            foreach ($imgMatches[0] as $imgTag) {
                $this->assertMatchesRegularExpression('/\bwidth="/i', $imgTag, "Missing width on {$url}: {$imgTag}");
                $this->assertMatchesRegularExpression('/\bheight="/i', $imgTag, "Missing height on {$url}: {$imgTag}");
            }
        }

        // Homepage uses responsive thumbnails, larger mobile brand logo, & zero skipped <h4> footer jumps
        $this->get('/')
            ->assertStatus(200)
            ->assertDontSee('<h4', false)
            ->assertSee('Ankita Garg')
            ->assertSee('site-brand-logo')
            ->assertSee('newlogo-sm.png')
            ->assertSee('thumbs/hero-crystals-480.jpg')
            ->assertSee('thumbs/sanctuary-ritual-480.jpg')
            ->assertSee('thumbs/founders/ankita-320.jpg')
            ->assertSee('thumbs/founders/vippul-320.jpg');
    }
}
