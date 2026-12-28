<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\ConsultationSlotController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CrystalController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\GiftingCategoryController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\MeaningController;
use App\Http\Controllers\Admin\NavigationMenuController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductTypeController;
use App\Http\Controllers\Admin\QrCodeController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ShippingMethodController;
use App\Http\Controllers\Admin\SubscriberController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Panel Routes (/admin)
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('login.submit');

Route::middleware('admin.auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Catalog & Discovery CRUD
    Route::resource('products', ProductController::class)->except(['show']);
    Route::post('products/{product}/images/{image}/primary', [ProductController::class, 'setPrimaryImage'])->name('products.images.primary');
    Route::delete('products/{product}/images/{image}', [ProductController::class, 'destroyImage'])->name('products.images.destroy');
    Route::post('products/{product}/variants', [ProductController::class, 'storeVariant'])->name('products.variants.store');
    Route::delete('products/{product}/variants/{variant}', [ProductController::class, 'destroyVariant'])->name('products.variants.destroy');

    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('product-types', ProductTypeController::class)->except(['show']);
    Route::resource('meanings', MeaningController::class)->except(['show']);
    Route::resource('crystals', CrystalController::class)->except(['show']);
    Route::resource('gifting', GiftingCategoryController::class)->except(['show']);

    // Orders & DB-Only Payments
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/export', [OrderController::class, 'exportCsv'])->name('orders.export');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::post('orders/{order}/delhivery/manifest', [OrderController::class, 'manifestDelhivery'])->name('orders.delhivery.manifest');
    Route::post('orders/{order}/delhivery/track', [OrderController::class, 'trackDelhivery'])->name('orders.delhivery.track');
    Route::get('orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');

    Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/transactions', [PaymentController::class, 'transactions'])->name('payments.transactions');
    Route::get('payments/export', [PaymentController::class, 'exportCsv'])->name('payments.export');
    Route::get('payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::patch('payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');

    // Customers, Coupons & Reviews
    Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');

    Route::resource('coupons', CouponController::class)->except(['show']);

    Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('reviews/{review}/approve', [ReviewController::class, 'approve'])->name('reviews.approve');
    Route::post('reviews/{review}/reject', [ReviewController::class, 'reject'])->name('reviews.reject');
    Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // CMS: Banners, Pages, Blogs, Certificates, Gallery, Header Menus, Bookings & Enquiries
    Route::resource('banners', BannerController::class)->except(['show']);
    Route::resource('menus', NavigationMenuController::class)->except(['show']);
    Route::resource('certificates', CertificateController::class)->except(['show']);
    Route::resource('gallery', GalleryController::class)->except(['show']);
    Route::get('pages', [PageController::class, 'index'])->name('pages.index');
    Route::get('pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit');
    Route::put('pages/{page}', [PageController::class, 'update'])->name('pages.update');
    Route::resource('blogs', BlogController::class)->except(['show']);

    Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::patch('bookings/{booking}', [BookingController::class, 'update'])->name('bookings.update');

    Route::get('subscribers', [SubscriberController::class, 'index'])->name('subscribers.index');
    Route::delete('subscribers/{subscriber}', [SubscriberController::class, 'destroy'])->name('subscribers.destroy');

    Route::get('slots', [ConsultationSlotController::class, 'index'])->name('slots.index');
    Route::post('slots', [ConsultationSlotController::class, 'store'])->name('slots.store');
    Route::post('slots/bulk', [ConsultationSlotController::class, 'bulkGenerate'])->name('slots.bulk');
    Route::patch('slots/{slot}', [ConsultationSlotController::class, 'update'])->name('slots.update');
    Route::delete('slots/{slot}', [ConsultationSlotController::class, 'destroy'])->name('slots.destroy');

    Route::get('enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
    Route::patch('enquiries/{enquiry}', [EnquiryController::class, 'update'])->name('enquiries.update');

    // Inventory, Reports, Admin Users & Settings
    Route::get('inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('inventory/adjust', [InventoryController::class, 'adjust'])->name('inventory.adjust');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('qr-codes', [QrCodeController::class, 'index'])->name('qr-codes.index');
    Route::get('qr-codes/download/{page}', [QrCodeController::class, 'download'])->name('qr-codes.download');

    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('users', [AdminUserController::class, 'store'])->name('users.store');
    Route::patch('users/{adminUser}', [AdminUserController::class, 'updateRole'])->name('users.update');
    Route::delete('users/{adminUser}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('settings/test-razorpay', [SettingController::class, 'testRazorpay'])->name('settings.test-razorpay');
    Route::post('settings/test-delhivery', [SettingController::class, 'testDelhivery'])->name('settings.test-delhivery');
    Route::resource('shipping', ShippingMethodController::class)->except(['show']);
});
