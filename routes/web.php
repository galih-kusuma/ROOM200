<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/faqs', 'support.faqs')->name('faqs');
Route::view('/shipping-returns', 'support.shipping')->name('shipping');
Route::view('/size-guide', 'support.size_guide')->name('size_guide');

Route::get('lang/{locale}', function ($locale) {
    if (! in_array($locale, ['en', 'id'])) {
        abort(400);
    }
   
    Session::put('locale', $locale);
   
    return redirect()->back();
})->name('lang.switch');


// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Product Routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/search', [ProductController::class, 'search'])->name('products.search');
Route::get('/new-arrivals', [ProductController::class, 'newArrivals'])->name('products.new_arrivals');
Route::get('/sale', [ProductController::class, 'sale'])->name('products.sale');
Route::get('/category/{slug}', [ProductController::class, 'category'])->name('products.category');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/add-to-cart/{id}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/remove-from-cart', [CartController::class, 'remove'])->name('cart.remove');

// Checkout & Order Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', [App\Http\Controllers\OrderController::class, 'create'])->name('checkout.index');
    Route::post('/checkout', [App\Http\Controllers\OrderController::class, 'store'])->name('checkout.place');
    Route::get('/orders', [App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');
    
    // Profile Routes
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        $totalProducts = \App\Models\Product::count();
        $totalCategories = \App\Models\Category::count();
        $totalOrders = \App\Models\Order::count();
        $lowStockProducts = \App\Models\Product::where('stock', '<', 10)->count();
        $totalRevenue = \App\Models\Order::whereIN('status', ['completed', 'shipped', 'processing'])->sum('total_price'); // Assuming these are valid "revenue" statuses or just sum all. Let's default to sum all if unsure, but typically we want real sales. Let's use sum of total_price.
        
        return view('admin.dashboard', compact('totalProducts', 'totalCategories', 'totalOrders', 'lowStockProducts', 'totalRevenue'));
    })->name('admin.dashboard');
    
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class)->names([
        'index' => 'admin.products.index',
        'create' => 'admin.products.create',
        'store' => 'admin.products.store',
        'edit' => 'admin.products.edit',
        'update' => 'admin.products.update',
        'destroy' => 'admin.products.destroy',
    ]);

    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class)->names([
        'index' => 'admin.categories.index',
        'create' => 'admin.categories.create',
        'store' => 'admin.categories.store',
        'edit' => 'admin.categories.edit',
        'update' => 'admin.categories.update',
        'destroy' => 'admin.categories.destroy',
    ]);
    
    
    Route::resource('orders', App\Http\Controllers\Admin\OrderController::class)->only(['index', 'update'])->names([
        'index' => 'admin.orders.index',
        'update' => 'admin.orders.update',
    ]);
    
    // Users Management
    Route::get('users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
});

// Payment Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/orders/{id}/payment', [App\Http\Controllers\OrderController::class, 'payment'])->name('orders.payment');
    Route::post('/orders/{id}/payment', [App\Http\Controllers\OrderController::class, 'uploadProof'])->name('orders.payment.upload');
});
