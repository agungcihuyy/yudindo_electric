<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminCatalogMetaController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdvisorController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Auth\CustomerPasswordResetController;
use App\Http\Controllers\Auth\CustomerVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\CustomerCartController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\MidtransPaymentController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\WhatsappOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/company-profile', [HomeController::class, 'index'])->name('company.profile');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::get('/belanja', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.legacy');
Route::get('/produk/{slug}', [ShopController::class, 'show'])->name('products.show');

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('login.store');
if (app()->environment(['local', 'testing'])) {
    Route::post('/login/demo', [LoginController::class, 'storeDemo'])
        ->middleware('throttle:6,1')
        ->name('login.demo');
}
Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('admin.auth')
    ->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('admin.auth')
    ->name('admin.dashboard');
Route::get('/dashboard/analytics', [DashboardController::class, 'analytics'])
    ->middleware('admin.auth')
    ->name('admin.analytics');
Route::get('/dashboard/orders/export', [DashboardController::class, 'exportOrders'])
    ->middleware('admin.auth')
    ->name('admin.orders.export');
Route::post('/dashboard/settings/test-mail', [DashboardController::class, 'sendTestMail'])
    ->middleware(['admin.auth', 'admin.only', 'throttle:6,1'])
    ->name('admin.settings.test-mail');
Route::get('/dashboard/audit-logs', [DashboardController::class, 'auditLogs'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.audit-logs.index');

Route::patch('/dashboard/orders/{orderId}/status', [WhatsappOrderController::class, 'updateStatus'])
    ->middleware('admin.auth')
    ->name('admin.orders.status');
Route::delete('/dashboard/orders/{orderId}', [WhatsappOrderController::class, 'destroy'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.orders.destroy');
Route::patch('/dashboard/reviews/{reviewId}/toggle', [ProductReviewController::class, 'toggleApproval'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.reviews.toggle');
Route::delete('/dashboard/reviews/{reviewId}', [ProductReviewController::class, 'destroy'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.reviews.destroy');

Route::get('/dashboard/images', [ImageController::class, 'index'])
    ->middleware('admin.auth')
    ->name('admin.images.index');
Route::post('/dashboard/images', [ImageController::class, 'store'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.images.store');
Route::delete('/dashboard/images/{image}', [ImageController::class, 'destroy'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.images.destroy');

Route::get('/dashboard/accounts', [AccountController::class, 'index'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.accounts.index');
Route::post('/dashboard/accounts', [AccountController::class, 'store'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.accounts.store');
Route::patch('/dashboard/accounts/{user}', [AccountController::class, 'update'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.accounts.update');
Route::delete('/dashboard/accounts/{user}', [AccountController::class, 'destroy'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.accounts.destroy');

Route::post('/dashboard/products', [AdminProductController::class, 'store'])
    ->middleware('admin.auth')
    ->name('admin.products.store');
Route::patch('/dashboard/products/{product}', [AdminProductController::class, 'update'])
    ->middleware('admin.auth')
    ->name('admin.products.update');
Route::patch('/dashboard/products/{product}/stock', [AdminProductController::class, 'adjustStock'])
    ->middleware('admin.auth')
    ->name('admin.products.stock');
Route::delete('/dashboard/products/{product}', [AdminProductController::class, 'destroy'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.products.destroy');

Route::post('/dashboard/vouchers', [VoucherController::class, 'store'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.vouchers.store');
Route::patch('/dashboard/vouchers/{voucher}', [VoucherController::class, 'update'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.vouchers.update');
Route::delete('/dashboard/vouchers/{voucher}', [VoucherController::class, 'destroy'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.vouchers.destroy');

Route::post('/dashboard/categories', [AdminCatalogMetaController::class, 'storeCategory'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.categories.store');
Route::patch('/dashboard/categories/{category}', [AdminCatalogMetaController::class, 'updateCategory'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.categories.update');
Route::delete('/dashboard/categories/{category}', [AdminCatalogMetaController::class, 'destroyCategory'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.categories.destroy');

Route::post('/dashboard/brands', [AdminCatalogMetaController::class, 'storeBrand'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.brands.store');
Route::patch('/dashboard/brands/{brand}', [AdminCatalogMetaController::class, 'updateBrand'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.brands.update');
Route::delete('/dashboard/brands/{brand}', [AdminCatalogMetaController::class, 'destroyBrand'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.brands.destroy');

Route::patch('/dashboard/settings', [AdminCatalogMetaController::class, 'updateSettings'])
    ->middleware(['admin.auth', 'admin.only'])
    ->name('admin.settings.update');

Route::get('/masuk', [CustomerAuthController::class, 'showLogin'])->name('customer.login');
Route::post('/masuk', [CustomerAuthController::class, 'login'])
    ->middleware('throttle:6,1')
    ->name('customer.login.store');
Route::get('/daftar', [CustomerAuthController::class, 'showRegister'])->name('customer.register');
Route::post('/daftar', [CustomerAuthController::class, 'register'])
    ->middleware('throttle:6,1')
    ->name('customer.register.store');
Route::post('/keluar', [CustomerAuthController::class, 'logout'])
    ->name('customer.logout');

Route::get('/lupa-password', [CustomerPasswordResetController::class, 'showForgotForm'])
    ->name('password.request');
Route::post('/lupa-password', [CustomerPasswordResetController::class, 'sendResetLink'])
    ->middleware('throttle:5,1')
    ->name('password.email');
Route::get('/reset-password/{token}', [CustomerPasswordResetController::class, 'showResetForm'])
    ->name('password.reset');
Route::post('/reset-password', [CustomerPasswordResetController::class, 'resetPassword'])
    ->middleware('throttle:5,1')
    ->name('password.update');

Route::get('/email/verify', [CustomerVerificationController::class, 'notice'])
    ->middleware('customer.auth')
    ->name('verification.notice');
Route::get('/email/verify/{id}/{hash}', [CustomerVerificationController::class, 'verify'])
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');
Route::post('/email/verification-notification', [CustomerVerificationController::class, 'resend'])
    ->middleware(['customer.auth', 'throttle:6,1'])
    ->name('verification.send');

Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])
    ->whereIn('provider', ['google'])
    ->name('customer.social.redirect');
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])
    ->whereIn('provider', ['google'])
    ->name('customer.social.callback');

Route::get('/api/products/stocks', [ShopController::class, 'stocks'])
    ->middleware('throttle:120,1')
    ->name('products.stocks');
Route::get('/api/cart', [CustomerCartController::class, 'show'])->name('customer.cart.show');
Route::put('/api/cart', [CustomerCartController::class, 'update'])
    ->middleware('throttle:60,1')
    ->name('customer.cart.update');
Route::post('/api/vouchers/validate', [VoucherController::class, 'validateCode'])
    ->middleware('throttle:30,1')
    ->name('vouchers.validate');
Route::get('/api/shipping/estimate', [MidtransPaymentController::class, 'shippingEstimate'])
    ->middleware('throttle:60,1')
    ->name('shipping.estimate');

Route::get('/checkout', [MidtransPaymentController::class, 'checkout'])
    ->middleware('customer.auth')
    ->name('checkout.index');

Route::get('/akun', [CustomerOrderController::class, 'editProfile'])
    ->middleware('customer.auth')
    ->name('customer.account.edit');
Route::patch('/akun', [CustomerOrderController::class, 'updateProfile'])
    ->middleware(['customer.auth', 'throttle:15,1'])
    ->name('customer.profile.update');

Route::get('/pesanan-saya', [CustomerOrderController::class, 'index'])
    ->middleware('customer.auth')
    ->name('customer.orders.index');
Route::post('/pesanan-saya/{orderId}/batal', [CustomerOrderController::class, 'cancel'])
    ->middleware(['customer.auth', 'throttle:20,1'])
    ->name('customer.orders.cancel');

Route::post('/checkout/whatsapp', [WhatsappOrderController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('checkout.whatsapp.store');

Route::post('/checkout/midtrans', [MidtransPaymentController::class, 'store'])
    ->middleware(['customer.auth', 'throttle:20,1'])
    ->name('checkout.midtrans.store');

Route::post('/midtrans/notification', [MidtransPaymentController::class, 'notification'])
    ->name('midtrans.notification');

Route::get('/midtrans/status/{orderId}', [MidtransPaymentController::class, 'status'])
    ->middleware('throttle:30,1')
    ->name('midtrans.status');

Route::get('/pembayaran/{orderId}/bayar', [MidtransPaymentController::class, 'showQris'])
    ->name('payment.pay');

Route::get('/pembayaran/{orderId}/qris', [MidtransPaymentController::class, 'showQris'])
    ->name('payment.qris');

Route::get('/pembayaran/{orderId}/qris/download', [MidtransPaymentController::class, 'downloadQris'])
    ->name('payment.qris.download');

Route::get('/pembayaran/{orderId}', [MidtransPaymentController::class, 'show'])
    ->name('payment.show');

Route::get('/lacak-pesanan', [OrderTrackingController::class, 'index'])
    ->name('orders.track');
Route::post('/lacak-pesanan', [OrderTrackingController::class, 'search'])
    ->middleware('throttle:20,1')
    ->name('orders.track.search');
Route::get('/pesanan/{orderId}/invoice', [OrderTrackingController::class, 'invoice'])
    ->name('orders.invoice');

Route::get('/kebijakan-privasi', [LegalController::class, 'privacy'])
    ->name('legal.privacy');
Route::get('/syarat-ketentuan', [LegalController::class, 'terms'])
    ->name('legal.terms');
Route::get('/kebijakan-garansi', [LegalController::class, 'warranty'])
    ->name('legal.warranty');

Route::post('/reviews', [ProductReviewController::class, 'store'])
    ->middleware('throttle:15,1')
    ->name('reviews.store');
Route::redirect('/katalog', '/#produk')->name('catalog');
Route::redirect('/produk', '/#produk')->name('products');
Route::redirect('/about', '/#tentang')->name('about');
Route::redirect('/layanan', '/#nilai')->name('services');
Route::redirect('/kontak', '/#kontak')->name('contact');

Route::post('/advisor/ask', [AdvisorController::class, 'ask'])
    ->middleware('throttle:15,1')
    ->name('advisor.ask');

Route::post('/advisor/chat', [AdvisorController::class, 'chat'])
    ->middleware('throttle:15,1')
    ->name('advisor.chat');

Route::post('/inquiries', [InquiryController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('inquiries.store');
