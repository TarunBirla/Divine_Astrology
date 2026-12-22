<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Crystal;
use App\Models\GiftingCategory;
use App\Models\Meaning;
use App\Models\Page;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FullPlatformAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_security_headers_and_customer_routes_render_cleanly(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $guestGetRoutes = [
            '/',
            '/shop',
            '/shop-by-category',
            '/shop-by-meaning',
            '/crystals',
            '/gifting',
            '/cart',
            '/track-order',
            '/login',
            '/register',
            '/forgot-password',
            '/about-us',
            '/book',
            '/certificates',
            '/gallery',
            '/contact-us',
            '/faq',
            '/blog',
            '/privacy-policy',
            '/terms-and-conditions',
            '/shipping-policy',
            '/return-and-refund-policy',
            '/setup',
        ];

        foreach ($guestGetRoutes as $uri) {
            $this->get($uri)->assertStatus(200);
        }

        // Empty cart redirects /checkout to /cart cleanly
        $this->get('/checkout')->assertRedirect('/cart');

        // Customer account views render when logged in
        $customer = User::create([
            'name' => 'Audit Customer',
            'email' => 'audit-customer@example.com',
            'password' => Hash::make('Password@123'),
            'is_admin' => false,
            'is_active' => true,
        ]);

        foreach (['/my-account', '/my-orders', '/my-transactions', '/my-addresses', '/wishlist'] as $uri) {
            $this->actingAs($customer)->get($uri)->assertStatus(200);
        }
    }

    public function test_all_admin_module_views_render_cleanly(): void
    {
        $admin = User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();

        $product = Product::firstOrFail();
        $category = Category::firstOrFail();
        $meaning = Meaning::firstOrFail();
        $crystal = Crystal::firstOrFail();
        $gifting = GiftingCategory::firstOrFail();
        $coupon = Coupon::firstOrFail();
        $banner = Banner::firstOrFail();
        $page = Page::firstOrFail();
        $blog = Blog::firstOrFail();

        $certificate = \App\Models\Certificate::firstOrFail();
        $galleryItem = \App\Models\GalleryItem::firstOrFail();
        $menuItem = \App\Models\NavigationItem::firstOrFail();

        $adminRoutes = [
            '/admin',
            '/admin/products',
            '/admin/products/create',
            "/admin/products/{$product->id}/edit",
            '/admin/categories',
            '/admin/categories/create',
            "/admin/categories/{$category->id}/edit",
            '/admin/meanings',
            '/admin/meanings/create',
            "/admin/meanings/{$meaning->id}/edit",
            '/admin/crystals',
            '/admin/crystals/create',
            "/admin/crystals/{$crystal->id}/edit",
            '/admin/gifting',
            '/admin/gifting/create',
            "/admin/gifting/{$gifting->id}/edit",
            '/admin/orders',
            '/admin/payments',
            '/admin/payments/transactions',
            '/admin/customers',
            '/admin/coupons',
            '/admin/coupons/create',
            "/admin/coupons/{$coupon->id}/edit",
            '/admin/reviews',
            '/admin/banners',
            '/admin/banners/create',
            "/admin/banners/{$banner->id}/edit",
            '/admin/menus',
            '/admin/menus/create',
            "/admin/menus/{$menuItem->id}/edit",
            '/admin/certificates',
            '/admin/certificates/create',
            "/admin/certificates/{$certificate->id}/edit",
            '/admin/gallery',
            '/admin/gallery/create',
            "/admin/gallery/{$galleryItem->id}/edit",
            '/admin/bookings',
            '/admin/slots',
            '/admin/subscribers',
            '/admin/pages',
            "/admin/pages/{$page->id}/edit",
            '/admin/blogs',
            '/admin/blogs/create',
            "/admin/blogs/{$blog->id}/edit",
            '/admin/enquiries',
            '/admin/inventory',
            '/admin/reports',
            '/admin/qr-codes',
            '/admin/users',
            '/admin/settings',
        ];

        foreach ($adminRoutes as $uri) {
            $this->actingAs($admin)->get($uri)->assertStatus(200);
        }
    }
}
