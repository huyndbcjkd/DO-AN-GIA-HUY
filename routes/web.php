<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\ProductController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\NewsletterController;

Route::get('/', [HomeController::class, 'index'])->name('customer.home');
Route::get('/search', [HomeController::class, 'search'])->name('customer.search');
Route::get('/products', [ProductController::class, 'index'])->name('customer.products');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('customer.product.detail');
Route::get('/category/{category_slug}', [ProductController::class, 'index'])->name('customer.category');

// Authentication
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
// Forgot Password (commented out vì controller không tồn tại)

// Custom reset password (user nhập email và mật khẩu mới trực tiếp)
Route::get('custom-reset-password', [App\Http\Controllers\Auth\CustomResetPasswordController::class, 'showCustomResetForm'])->name('password.custom.reset');
 Route::post('custom-reset-password', [App\Http\Controllers\Auth\CustomResetPasswordController::class, 'customReset'])->name('password.custom.update');
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

// Customer Routes
Route::middleware('auth')->prefix('customer')->name('customer.')->group(function () {
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');


    // Favorite Products (Wishlist)
    Route::get('/favorites', [\App\Http\Controllers\FavoriteProductController::class, 'index'])->name('favorites.index');
    Route::post('/favorites', [\App\Http\Controllers\FavoriteProductController::class, 'store'])->name('favorites.store');
    Route::delete('/favorites', [\App\Http\Controllers\FavoriteProductController::class, 'destroy'])->name('favorites.destroy');

    // Product Reviews
    Route::post('/products/{product}/reviews', [\App\Http\Controllers\Customer\ReviewController::class, 'store'])->name('products.reviews.store');

    // Checkout & Orders
// Trang Về chúng tôi
Route::get('/about', function () {
    return view('customer.about');
})->name('about');

// Trang Liên hệ
Route::get('/contact', function () {
    return view('customer.contact');
})->name('contact');
    Route::get('/checkout', [OrderController::class, 'showCheckout'])->name('checkout');
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout.post');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('my-orders');
    Route::get('/order/{order}', [OrderController::class, 'showDetail'])->name('order.detail');
    Route::post('/order/{order}/cancel', [OrderController::class, 'cancel'])->name('order.cancel');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'changePassword'])->name('profile.password');
});

// Admin Routes
Route::middleware(['auth', \App\Http\Middleware\IsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/orders/{order}/update-status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // Products
    Route::get('/products/search', [AdminProductController::class, 'search'])->name('products.search');
    Route::resource('products', AdminProductController::class);

    // Categories
    Route::resource('categories', CategoryController::class);

    // Orders
    Route::get('/orders/search', [AdminOrderController::class, 'search'])->name('orders.search');
    Route::resource('orders', AdminOrderController::class, ['except' => 'create', 'edit']);
    Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');

    // Users
    Route::get('/users/search', [UserController::class, 'search'])->name('users.search');
    Route::resource('users', UserController::class, ['except' => 'create', 'store']);
    Route::post('/users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Newsletter
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
