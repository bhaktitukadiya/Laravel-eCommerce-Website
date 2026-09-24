<?php

use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\Auth\LoginController as AdminLoginController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\GeneralSettingController;
use App\Http\Controllers\Admin\PaymentSettingController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\SubscriberController as AdminSubscriberController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Frontend\CustomerMessageController;
use App\Http\Controllers\Frontend\CustomerProfileController;
use App\Http\Controllers\Frontend\CustomerAddressController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\NewsletterController;
use App\Http\Controllers\Frontend\ReviewController as FrontendReviewController;
use App\Http\Controllers\Frontend\UpiPaymentController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\Frontend\CustomerAuthController;
use App\Http\Controllers\Frontend\SocialAuthController;
use App\Http\Controllers\Frontend\PageController;

// ─── Frontend Public Routes ───────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/latest', fn () => redirect()->route('shop.index', ['sort' => 'latest']));
Route::get('/shop/sale', fn () => redirect()->route('shop.index', ['on_sale' => 1]));
Route::get('/shop/{category}', function ($category) {
    if ($category === 'latest') {
        return redirect()->route('shop.index', ['sort' => 'latest']);
    }
    if ($category === 'sale') {
        return redirect()->route('shop.index', ['on_sale' => 1]);
    }
    return redirect()->route('shop.index', ['category' => $category]);
});
Route::get('/search-suggestions', [ShopController::class, 'suggestions'])->name('shop.suggestions');
Route::get('/products/{product}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/product/{product}', [ShopController::class, 'show']);

// Static Information Pages & Help Center
Route::get('/about', [PageController::class, 'about'])->name('pages.about');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::get('/presentation', fn () => response()->file(public_path('presentation.html')))->name('presentation');
Route::get('/documentation', fn () => response()->file(public_path('documentation.html')))->name('documentation');
Route::get('/project-report', fn () => response()->file(public_path('documentation.html')))->name('project-report');
Route::post('/contact', [PageController::class, 'contactSubmit'])->name('pages.contact.submit');
Route::get('/support', [PageController::class, 'contact'])->name('pages.support');
Route::get('/faq', [PageController::class, 'faq'])->name('pages.faq');
Route::get('/faqs', fn () => redirect()->route('pages.faq'));
Route::get('/help', [PageController::class, 'faq'])->name('pages.help');
Route::get('/help-center', fn () => redirect()->route('pages.faq'));
Route::get('/terms', [PageController::class, 'terms'])->name('pages.terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('pages.privacy');
Route::get('/shipping', [PageController::class, 'shipping'])->name('pages.shipping');

// Shopping Bag / Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{item}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{item}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon');
Route::post('/cart/coupon/apply', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::post('/cart/coupon/remove', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::post('/checkout/coupon/apply', [CartController::class, 'applyCoupon'])->name('checkout.coupon.apply');
Route::post('/checkout/coupon/remove', [CartController::class, 'removeCoupon'])->name('checkout.coupon.remove');

// Wishlist Routes (Customer Must Be Logged In)
Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
});

// Customer Auth & Socialite Routes
Route::get('/login', [CustomerAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.post');
Route::get('/register', [CustomerAuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.post');
Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');

// Socialite OAuth Routes (Google)
Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirectToProvider'])->name('social.redirect');
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'handleProviderCallback'])->name('social.callback');

Route::post('/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::post('/products/{product}/reviews', [FrontendReviewController::class, 'store'])->middleware('auth')->name('products.reviews.store');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/payment/razorpay/{order}', [\App\Http\Controllers\Frontend\RazorpayPaymentController::class, 'show'])->name('payment.razorpay.show');
Route::post('/payment/razorpay/{order}/callback', [\App\Http\Controllers\Frontend\RazorpayPaymentController::class, 'callback'])->name('payment.razorpay.callback');
Route::get('/payment/upi/{order}', [UpiPaymentController::class, 'show'])->name('payment.upi.show');
Route::post('/payment/upi/{order}/confirm', [UpiPaymentController::class, 'confirm'])->name('payment.upi.confirm');
Route::get('/orders/{order}/invoice', [\App\Http\Controllers\Frontend\InvoiceController::class, 'show'])->name('orders.invoice');
Route::get('/customer/orders/{order}/invoice', [\App\Http\Controllers\Frontend\InvoiceController::class, 'show'])->name('customer.orders.invoice');
Route::get('/admin/orders/{order}/invoice', [\App\Http\Controllers\Frontend\InvoiceController::class, 'show'])->name('admin.orders.invoice');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Customer Account Routes
Route::middleware(['auth'])->prefix('customer')->as('customer.')->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [CustomerController::class, 'orders'])->name('orders');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::get('/messages', [CustomerMessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{message}', [CustomerMessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{message}/reply', [CustomerMessageController::class, 'reply'])->name('messages.reply');
    Route::get('/profile', [CustomerProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [CustomerProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [CustomerProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/addresses', [CustomerAddressController::class, 'index'])->name('addresses.index');
    Route::post('/addresses', [CustomerAddressController::class, 'store'])->name('addresses.store');
    Route::match(['post', 'put'], '/addresses/{address}', [CustomerAddressController::class, 'update'])->name('addresses.update');
    Route::match(['post', 'delete'], '/addresses/{address}', [CustomerAddressController::class, 'destroy'])->name('addresses.destroy');
    Route::match(['post', 'patch'], '/addresses/{address}/default', [CustomerAddressController::class, 'setDefault'])->name('addresses.default');
});

// ─── Admin Guest Routes ───────────────────────────────────────────────────────
Route::prefix('admin')->group(function () {
    Route::get('login', [AdminLoginController::class, 'create'])->name('admin.login');
    Route::post('login', [AdminLoginController::class, 'store'])->name('admin.login.store');
});

// ─── Admin Authenticated Routes ───────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::post('logout', [AdminLoginController::class, 'destroy'])->name('admin.logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin Profile Management Routes
    Route::get('profile', [AdminProfileController::class, 'index'])->name('admin.profile.index');
    Route::put('profile', [AdminProfileController::class, 'updateProfile'])->name('admin.profile.update');
    Route::put('profile/password', [AdminProfileController::class, 'updatePassword'])->name('admin.profile.password');

    // Categories, Sub Categories, Brands, Products & Coupons Management
    Route::resource('categories', CategoryController::class)->names('admin.categories');
    Route::resource('sub-categories', SubCategoryController::class)->names('admin.sub-categories');
    Route::resource('brands', BrandController::class)->names('admin.brands');
    Route::resource('products', ProductController::class)->names('admin.products');
    Route::delete('product-images/{productImage}', [ProductController::class, 'deleteGalleryImage'])->name('admin.products.gallery.destroy');
    Route::resource('coupons', CouponController::class)->names('admin.coupons');
    Route::resource('sliders', SliderController::class)->names('admin.sliders');
    Route::patch('sliders/{slider}/toggle-status', [SliderController::class, 'toggleStatus'])->name('admin.sliders.toggle-status');
    Route::resource('orders', OrderController::class)->only(['index', 'show', 'destroy'])->names('admin.orders');
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.update-status');
    Route::resource('customers', AdminCustomerController::class)->only(['index', 'show', 'destroy'])->names('admin.customers');
    Route::patch('customers/{customer}/toggle-status', [AdminCustomerController::class, 'toggleStatus'])->name('admin.customers.toggle-status');
    Route::resource('reviews', AdminReviewController::class)->only(['index', 'show', 'destroy'])->names('admin.reviews');
    Route::get('settings/payment', [PaymentSettingController::class, 'index'])->name('admin.settings.payment');
    Route::get('settings/payment/index', [PaymentSettingController::class, 'index'])->name('admin.settings.payment.index');
    Route::post('settings/payment', [PaymentSettingController::class, 'update'])->name('admin.settings.payment.update');
    Route::get('settings/general', [GeneralSettingController::class, 'index'])->name('admin.settings.general');
    Route::get('settings/general/index', [GeneralSettingController::class, 'index'])->name('admin.settings.general.index');
    Route::post('settings/general', [GeneralSettingController::class, 'update'])->name('admin.settings.general.update');

    // Contact Messages & Customer Support Conversations
    Route::get('contact-messages', [AdminContactMessageController::class, 'index'])->name('admin.contact-messages.index');
    Route::get('contact-messages/{contactMessage}', [AdminContactMessageController::class, 'show'])->name('admin.contact-messages.show');
    Route::post('contact-messages/{contactMessage}/reply', [AdminContactMessageController::class, 'reply'])->name('admin.contact-messages.reply');
    Route::patch('contact-messages/{contactMessage}/status', [AdminContactMessageController::class, 'updateStatus'])->name('admin.contact-messages.status');
    Route::delete('contact-messages/{contactMessage}', [AdminContactMessageController::class, 'destroy'])->name('admin.contact-messages.destroy');

    // Subscriber Management Routes
    Route::get('subscribers', [AdminSubscriberController::class, 'index'])->name('admin.subscribers.index');
    Route::get('subscribers/send-mail', [AdminSubscriberController::class, 'sendMailForm'])->name('admin.subscribers.send-mail');
    Route::post('subscribers/send-mail', [AdminSubscriberController::class, 'sendMail'])->name('admin.subscribers.send-mail.submit');
    Route::patch('subscribers/{subscriber}/toggle-status', [AdminSubscriberController::class, 'toggleStatus'])->name('admin.subscribers.toggle-status');
    Route::delete('subscribers/{subscriber}', [AdminSubscriberController::class, 'destroy'])->name('admin.subscribers.destroy');

    // Role Management Routes
    Route::get('/roles', [RoleController::class, 'index'])
        ->middleware('permission:role.view')
        ->name('admin.roles.index');
    Route::get('/roles/create', [RoleController::class, 'create'])
        ->middleware('permission:role.create')
        ->name('admin.roles.create');
    Route::post('/roles', [RoleController::class, 'store'])
        ->middleware('permission:role.create')
        ->name('admin.roles.store');
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])
        ->middleware('permission:role.edit')
        ->name('admin.roles.edit');
    Route::get('/roles/{role}/show', [RoleController::class, 'show'])
        ->middleware('permission:role.show')
        ->name('admin.roles.show');
    Route::put('/roles/{role}', [RoleController::class, 'update'])
        ->middleware('permission:role.edit')
        ->name('admin.roles.update');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
        ->middleware('permission:role.delete')
        ->name('admin.roles.destroy');

    Route::resource('permissions', PermissionController::class);
    Route::resource('users', UserController::class);
});

require __DIR__.'/auth.php';
