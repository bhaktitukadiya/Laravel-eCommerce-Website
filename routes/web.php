<?php

use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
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
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\NewsletterController;
use App\Http\Controllers\Frontend\ReviewController as FrontendReviewController;
use App\Http\Controllers\Frontend\UpiPaymentController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::post('/products/{product}/reviews', [FrontendReviewController::class, 'store'])->middleware('auth')->name('products.reviews.store');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/payment/upi/{order}', [UpiPaymentController::class, 'show'])->name('payment.upi.show');
Route::post('/payment/upi/{order}/confirm', [UpiPaymentController::class, 'confirm'])->name('payment.upi.confirm');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Customer Routes
Route::middleware(['auth', 'role:Customer'])->prefix('customer')->as('customer.')->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [CustomerController::class, 'orders'])->name('orders');
});

Route::middleware(['auth'])->prefix('admin')->group(function () {

        Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');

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
        Route::resource('orders', OrderController::class)->only(['index', 'show', 'destroy'])->names('admin.orders');
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.update-status');
        Route::resource('customers', AdminCustomerController::class)->only(['index', 'show', 'destroy'])->names('admin.customers');
        Route::patch('customers/{customer}/toggle-status', [AdminCustomerController::class, 'toggleStatus'])->name('admin.customers.toggle-status');
        Route::resource('reviews', AdminReviewController::class)->only(['index', 'show', 'destroy'])->names('admin.reviews');
        Route::patch('reviews/{review}/toggle-status', [AdminReviewController::class, 'toggleStatus'])->name('admin.reviews.toggle-status');
        Route::get('settings/payment', [PaymentSettingController::class, 'index'])->name('admin.settings.payment.index');
        Route::post('settings/payment', [PaymentSettingController::class, 'update'])->name('admin.settings.payment.update');
        Route::get('settings/general', [GeneralSettingController::class, 'index'])->name('admin.settings.general.index');
        Route::post('settings/general', [GeneralSettingController::class, 'update'])->name('admin.settings.general.update');

        // Subscriber Management Routes
        Route::get('subscribers', [AdminSubscriberController::class, 'index'])->name('admin.subscribers.index');
        Route::get('subscribers/send-mail', [AdminSubscriberController::class, 'sendMailForm'])->name('admin.subscribers.send-mail');
        Route::post('subscribers/send-mail', [AdminSubscriberController::class, 'sendMail'])->name('admin.subscribers.send-mail.submit');
        Route::patch('subscribers/{subscriber}/toggle-status', [AdminSubscriberController::class, 'toggleStatus'])->name('admin.subscribers.toggle-status');
        Route::delete('subscribers/{subscriber}', [AdminSubscriberController::class, 'destroy'])->name('admin.subscribers.destroy');

        // Role Management Routes
//        Route::resource('roles', RoleController::class);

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
