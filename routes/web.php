<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogDiscoveryController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ShowcaseController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Storefront Web Routes (Divine Astrology)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/newsletter/subscribe', [HomeController::class, 'subscribeNewsletter'])->middleware('throttle:10,1')->name('newsletter.subscribe');

// Shop & Live Search
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/search/suggestions', [ShopController::class, 'suggestions'])->middleware('throttle:60,1')->name('search.suggestions');

// Category Discovery
Route::get('/shop-by-category', [CatalogDiscoveryController::class, 'categories'])->name('categories.index');
Route::get('/category/{slug}', [CatalogDiscoveryController::class, 'showCategory'])->name('categories.show');

// Product Types Discovery
Route::get('/product-types', [CatalogDiscoveryController::class, 'productTypes'])->name('product-types.index');
Route::get('/product-type/{slug}', [CatalogDiscoveryController::class, 'showProductType'])->name('product-types.show');

// Meaning / Intention Discovery
Route::get('/shop-by-meaning', [CatalogDiscoveryController::class, 'meanings'])->name('meanings.index');
Route::get('/meaning/{slug}', [CatalogDiscoveryController::class, 'showMeaning'])->name('meanings.show');

// Crystal Collection
Route::get('/crystals', [CatalogDiscoveryController::class, 'crystals'])->name('crystals.index');
Route::get('/crystal/{slug}', [CatalogDiscoveryController::class, 'showCrystal'])->name('crystals.show');

// Gifting & Bulk Corporate Enquiry
Route::get('/gifting', [CatalogDiscoveryController::class, 'gifting'])->name('gifting.index');
Route::get('/gifting/{slug}', [CatalogDiscoveryController::class, 'showGifting'])->name('gifting.show');
Route::post('/gifting/enquiry', [CatalogDiscoveryController::class, 'submitBulkGiftingEnquiry'])->middleware('throttle:5,1')->name('gifting.enquiry');

// Product Detail & Quick View
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');
Route::get('/products/{slug}/quick-view', [ProductController::class, 'quickView'])->name('product.quick-view');

// Cart (Guest + Logged-In)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/drawer', [CartController::class, 'drawer'])->name('cart.drawer');
Route::post('/cart/add', [CartController::class, 'add'])->middleware('throttle:60,1')->name('cart.add');
Route::patch('/cart/items/{item}', [CartController::class, 'updateItem'])->middleware('throttle:60,1')->name('cart.items.update');
Route::delete('/cart/items/{item}', [CartController::class, 'removeItem'])->middleware('throttle:60,1')->name('cart.items.remove');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->middleware('throttle:20,1')->name('cart.coupon.apply');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->middleware('throttle:20,1')->name('cart.coupon.remove');

// Checkout, Order Success & Order Tracking (Guest + Logged-In)
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::get('/checkout/stock-check', [CheckoutController::class, 'stockCheck'])->middleware('throttle:60,1')->name('checkout.stock-check');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:15,1')->name('checkout.store');
Route::post('/checkout/razorpay/order', [CheckoutController::class, 'createRazorpayOrder'])->middleware('throttle:20,1')->name('checkout.razorpay.order');
Route::post('/checkout/razorpay/verify', [CheckoutController::class, 'verifyRazorpayPayment'])->middleware('throttle:20,1')->name('checkout.razorpay.verify');
Route::get('/shipping/check-pincode', [CheckoutController::class, 'checkPincode'])->middleware('throttle:30,1')->name('shipping.check-pincode');
Route::get('/order-success/{token}', [CheckoutController::class, 'success'])->name('order.success');
Route::get('/track-order', [CheckoutController::class, 'trackForm'])->name('order.track');
Route::post('/track-order', [CheckoutController::class, 'trackSearch'])->middleware('throttle:15,1')->name('order.track.search');

// Customer Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->middleware('throttle:5,1')->name('register.submit');
    Route::get('/forgot-password', [CustomerAuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [CustomerAuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [CustomerAuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [CustomerAuthController::class, 'resetPassword'])->middleware('throttle:5,1')->name('password.update');
});

// Logged-In Customer Account & Wishlist
Route::middleware('auth')->group(function () {
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    Route::get('/my-account', [AccountController::class, 'dashboard'])->name('account.dashboard');
    Route::post('/my-account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::get('/my-orders', [AccountController::class, 'orders'])->name('account.orders');
    Route::get('/my-transactions', [AccountController::class, 'transactions'])->name('account.transactions');
    Route::get('/my-orders/{orderNumber}', [AccountController::class, 'showOrder'])->name('account.orders.show');
    Route::post('/my-orders/{orderNumber}/cancel', [AccountController::class, 'cancelOrder'])->name('account.orders.cancel');
    Route::get('/my-addresses', [AccountController::class, 'addresses'])->name('account.addresses');
    Route::post('/my-addresses', [AccountController::class, 'storeAddress'])->name('account.addresses.store');
    Route::post('/my-addresses/{address}/default', [AccountController::class, 'setDefaultAddress'])->name('account.addresses.default');
    Route::delete('/my-addresses/{address}', [AccountController::class, 'destroyAddress'])->name('account.addresses.destroy');
});

// Product Reviews
Route::post('/product/{product}/reviews', [ReviewController::class, 'store'])->middleware('throttle:5,1')->name('product.reviews.store');

// Blog & Editorial
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Contact, Consultation Booking, Certificates, Gallery & CMS Pages
Route::get('/certificates', [ShowcaseController::class, 'certificates'])->name('certificates.index');
Route::get('/gallery', [ShowcaseController::class, 'gallery'])->name('gallery.index');

Route::get('/consultation-slots', [BookingController::class, 'slotsByDate'])->name('booking.slots');
Route::get('/book', [BookingController::class, 'create'])->name('booking.create');
Route::post('/book', [BookingController::class, 'store'])->middleware('throttle:10,1')->name('booking.store');
Route::post('/book/razorpay/order', [BookingController::class, 'createRazorpayOrder'])->middleware('throttle:20,1')->name('booking.razorpay.order');
Route::post('/book/razorpay/verify', [BookingController::class, 'verifyRazorpayPayment'])->middleware('throttle:20,1')->name('booking.razorpay.verify');
Route::post('/ai-assistant/book', [BookingController::class, 'storeFromAssistant'])->middleware('throttle:10,1')->name('assistant.book');

Route::get('/contact-us', [PageController::class, 'contact'])->name('contact');
Route::post('/contact-us', [PageController::class, 'submitContact'])->middleware('throttle:5,1')->name('contact.submit');

Route::get('/about-us', [PageController::class, 'show'])->defaults('slug', 'about-us')->name('pages.about');
Route::get('/faq', [PageController::class, 'show'])->defaults('slug', 'faq')->name('pages.faq');
Route::get('/privacy-policy', [PageController::class, 'show'])->defaults('slug', 'privacy-policy')->name('pages.privacy');
Route::get('/terms-and-conditions', [PageController::class, 'show'])->defaults('slug', 'terms-and-conditions')->name('pages.terms');
Route::get('/shipping-policy', [PageController::class, 'show'])->defaults('slug', 'shipping-policy')->name('pages.shipping');
Route::get('/ritual', [PageController::class, 'show'])->defaults('slug', 'ritual')->name('pages.ritual');
Route::get('/return-and-refund-policy', [PageController::class, 'show'])->defaults('slug', 'return-and-refund-policy')->name('pages.returns');

// SEO
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/llms.txt', [SeoController::class, 'llms'])->name('seo.llms');
Route::get('/llms-full.txt', [SeoController::class, 'llmsFull'])->name('seo.llms_full');

// Hybrid Rule-Based Chatbot Backend API
Route::prefix('chatbot')->name('chatbot.')->group(function () {
    Route::post('/start', [ChatbotController::class, 'start'])->middleware('throttle:30,1')->name('start');
    Route::post('/message', [ChatbotController::class, 'message'])->middleware('throttle:40,1')->name('message');
    Route::post('/action', [ChatbotController::class, 'action'])->middleware('throttle:40,1')->name('action');
    Route::get('/history', [ChatbotController::class, 'history'])->middleware('throttle:60,1')->name('history');
    Route::post('/clear', [ChatbotController::class, 'clear'])->middleware('throttle:20,1')->name('clear');
});
