<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CmsController;
use App\Http\Controllers\NotificationController;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminFleetController;
use App\Http\Controllers\Admin\AdminMaintenanceController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminCmsController;
use App\Http\Controllers\Admin\AdminPromotionController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Admin\AdminRentalLogController;
use App\Http\Controllers\Admin\AdminAnalyticsController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\MigrationHelperController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/newsletter/subscribe', [HomeController::class, 'subscribeNewsletter'])->name('newsletter.subscribe');

Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::post('/product/{id}/check-rental', [ProductController::class, 'checkRentalAvailability'])->name('products.check_rental');
Route::post('/product/{id}/review', [ProductController::class, 'submitReview'])->name('products.review');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/mini', [CartController::class, 'getMiniCart'])->name('cart.mini');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'updateQuantity'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon');
Route::get('/about', [CmsController::class, 'about'])->name('cms.about');

/* Static Legal & Policy Pages (Non-database static templates) */
Route::get('/privacy-policy', [CmsController::class, 'privacyPolicy'])->name('pages.privacy');
Route::get('/terms-and-conditions', [CmsController::class, 'termsAndConditions'])->name('pages.terms');

Route::get('/faqs', [CmsController::class, 'faqs'])->name('cms.faqs');
Route::get('/contact', [CmsController::class, 'contact'])->name('cms.contact');
Route::post('/contact', [CmsController::class, 'submitContact'])->name('cms.contact.submit');
Route::get('/page/{slug}', [CmsController::class, 'showPage'])->name('cms.page');

/*
|--------------------------------------------------------------------------
| Editorial Blog, RSS, SEO, GEO (llms.txt) & Safe Migration Routes
|--------------------------------------------------------------------------
*/
Route::get('/fix-analytics-blogs-migration', [MigrationHelperController::class, 'fixAnalyticsAndBlogs'])->name('migration.fix_analytics_blogs');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/llms.txt', [SeoController::class, 'llmsTxt'])->name('seo.llms_txt');
Route::get('/blogs/feed', [BlogController::class, 'feed'])->name('blogs.feed');
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('blogs.show');

/*
|--------------------------------------------------------------------------
| Protected Checkout Routes (Requires Auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/confirmation/{orderNumber}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Common Single Login for Admin & Customer)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/app/sso', [AuthController::class, 'ssoLogin'])->name('app.sso');

/*
|--------------------------------------------------------------------------
| Customer Portal & Notification Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('customer')->as('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders', [CustomerDashboardController::class, 'orders'])->name('orders');
    Route::get('/orders/{orderNumber}', [CustomerDashboardController::class, 'orderDetail'])->name('order_detail');
    Route::get('/rentals', [CustomerDashboardController::class, 'rentals'])->name('rentals');
    Route::post('/rentals/{orderId}/extend', [CustomerDashboardController::class, 'extendRental'])->name('rentals.extend');
    Route::post('/rentals/{orderId}/return', [CustomerDashboardController::class, 'requestReturn'])->name('rentals.return');
    Route::get('/wishlist', [CustomerDashboardController::class, 'wishlist'])->name('wishlist');
    Route::post('/wishlist/toggle/{productId}', [CustomerDashboardController::class, 'toggleWishlist'])->name('wishlist.toggle');
    Route::get('/profile', [CustomerDashboardController::class, 'profile'])->name('profile');
    Route::post('/profile', [CustomerDashboardController::class, 'updateProfile'])->name('profile.update');

    /* Real-Time Notification Routes */
    Route::get('/notifications', [NotificationController::class, 'getNotifications'])->name('notifications.index');
    Route::post('/notifications/read/{id}', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read_all');
});

/*
|--------------------------------------------------------------------------
| Admin Suite Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->as('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard-revenue-data', [AdminDashboardController::class, 'analyticsData'])->name('dashboard.revenue_data');
    
    /* Analytics & Visitors Telemetry */
    Route::get('/analytics', [AdminAnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/analytics/chart-data', [AdminAnalyticsController::class, 'chartData'])->name('analytics.chart_data');

    /* Editorial & Blogs Management */
    Route::resource('blogs', AdminBlogController::class)->except(['show']);
    Route::post('/blogs/{blog}/toggle-status', [AdminBlogController::class, 'toggleStatus'])->name('blogs.toggle_status');

    Route::resource('products', AdminProductController::class);
    
    Route::get('/fleet', [AdminFleetController::class, 'index'])->name('fleet.index');
    Route::post('/fleet', [AdminFleetController::class, 'store'])->name('fleet.store');
    Route::post('/fleet/{id}/status', [AdminFleetController::class, 'updateStatus'])->name('fleet.status');
    Route::post('/fleet/{id}/sync-gps', [AdminFleetController::class, 'syncGps'])->name('fleet.sync_gps');

    /* Rental Products Logs & Damage/Maintenance Reports */
    Route::get('/rental-logs', [AdminRentalLogController::class, 'index'])->name('rental_logs.index');
    Route::get('/rental-logs/{id}', [AdminRentalLogController::class, 'show'])->name('rental_logs.show');
    Route::post('/rental-logs/{id}/status', [AdminRentalLogController::class, 'updateProductStatus'])->name('rental_logs.update_status');
    Route::post('/rental-logs/damage-log', [AdminRentalLogController::class, 'storeDamageLog'])->name('rental_logs.store_damage');
    Route::put('/rental-logs/damage-log/{id}', [AdminRentalLogController::class, 'updateDamageLog'])->name('rental_logs.update_damage');
    Route::delete('/rental-logs/damage-log/{id}', [AdminRentalLogController::class, 'destroyDamageLog'])->name('rental_logs.destroy_damage');
    Route::post('/rental-logs/maintenance-log', [AdminRentalLogController::class, 'storeMaintenanceLog'])->name('rental_logs.store_maintenance');

    Route::get('/maintenance', [AdminMaintenanceController::class, 'index'])->name('maintenance.index');
    Route::post('/maintenance', [AdminMaintenanceController::class, 'store'])->name('maintenance.store');
    Route::put('/maintenance/{id}', [AdminMaintenanceController::class, 'update'])->name('maintenance.update');

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{id}/record-payment', [AdminOrderController::class, 'recordPayment'])->name('orders.record_payment');
    Route::post('/orders/{id}/mark-returned', [AdminOrderController::class, 'markReturned'])->name('orders.mark_returned');
    Route::post('/orders/item/{orderItemId}/assign-unit', [AdminOrderController::class, 'assignUnit'])->name('orders.assign_unit');
    Route::post('/orders/{id}/send-expiration-reminder', [AdminOrderController::class, 'sendExpirationReminder'])->name('orders.send_expiration_reminder');
    Route::post('/orders/send-bulk-expiration-reminders', [AdminOrderController::class, 'sendBulkExpirationReminders'])->name('orders.send_bulk_expiration_reminders');

    Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');

    Route::get('/cms/banners', [AdminCmsController::class, 'banners'])->name('cms.banners');
    Route::post('/cms/banners', [AdminCmsController::class, 'storeBanner'])->name('cms.banners.store');
    Route::get('/cms/banners/{id}/edit', [AdminCmsController::class, 'editBanner'])->name('cms.banners.edit');
    Route::put('/cms/banners/{id}', [AdminCmsController::class, 'updateBanner'])->name('cms.banners.update');
    Route::delete('/cms/banners/{id}', [AdminCmsController::class, 'destroyBanner'])->name('cms.banners.destroy');
    Route::post('/cms/banners/{id}/toggle', [AdminCmsController::class, 'toggleBanner'])->name('cms.banners.toggle');
    Route::get('/cms/pages', [AdminCmsController::class, 'pages'])->name('cms.pages');
    Route::get('/cms/pages/{id}/edit', [AdminCmsController::class, 'editPage'])->name('cms.pages.edit');
    Route::put('/cms/pages/{id}', [AdminCmsController::class, 'updatePage'])->name('cms.pages.update');
    Route::get('/cms/faqs', [AdminCmsController::class, 'faqs'])->name('cms.faqs');
    Route::post('/cms/faqs', [AdminCmsController::class, 'storeFaq'])->name('cms.faqs.store');

    Route::get('/promotions', [AdminPromotionController::class, 'index'])->name('promotions.index');
    Route::post('/promotions', [AdminPromotionController::class, 'store'])->name('promotions.store');
    Route::post('/promotions/{id}/toggle', [AdminPromotionController::class, 'toggle'])->name('promotions.toggle');

    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/{id}/status', [AdminReviewController::class, 'updateStatus'])->name('reviews.status');
    Route::delete('/reviews/{id}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
});
