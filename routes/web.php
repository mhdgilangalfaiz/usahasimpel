<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\SellerController;

// ==========================================
// PUBLIC ROUTES
// ==========================================
Route::get('/', function () {
    return view('index');
})->name('home');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// BUYER ROUTES (role: buyer)
// ==========================================
Route::middleware(['auth', 'role:buyer'])->prefix('buyer')->name('buyer.')->group(function () {
    Route::get('/dashboard', [BuyerController::class, 'dashboard'])->name('dashboard');
    Route::get('/products', [BuyerController::class, 'browseProducts'])->name('products');
    Route::get('/products/{id}', [BuyerController::class, 'productDetail'])->name('products.detail');
    Route::get('/orders', [BuyerController::class, 'myOrders'])->name('orders');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('/profile', [BuyerController::class, 'profile'])->name('profile');
    Route::put('/profile', [BuyerController::class, 'updateProfile'])->name('profile.update');
    Route::get('/wishlist', [BuyerController::class, 'wishlist'])->name('wishlist');
    Route::get('/reviews', [BuyerController::class, 'reviews'])->name('reviews');
});

// ==========================================
// SELLER ROUTES (role: seller)
// ==========================================
Route::middleware(['auth', 'role:seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', [SellerController::class, 'dashboard'])->name('dashboard');

    // Product Management
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Order Management
    Route::get('/orders', [SellerController::class, 'orders'])->name('orders.index');
    Route::put('/orders/{id}/status', [SellerController::class, 'updateOrderStatus'])->name('orders.status');

    // Profile
    Route::get('/profile', [SellerController::class, 'profile'])->name('profile');
    Route::put('/profile', [SellerController::class, 'updateProfile'])->name('profile.update');
});

// ==========================================
// ADMIN ROUTES (role: admin)
// ==========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // User Management
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::get('/users/{id}', [AdminController::class, 'userDetail'])->name('users.show');
    Route::put('/users/{id}/status', [AdminController::class, 'toggleUserStatus'])->name('users.status');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');

    // Product Management
    Route::get('/products', [AdminController::class, 'products'])->name('products.index');
    Route::put('/products/{id}/status', [AdminController::class, 'toggleProductStatus'])->name('products.status');
    Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])->name('products.delete');

    // Order Management
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders.index');
    Route::get('/orders/{id}', [AdminController::class, 'orderDetail'])->name('orders.show');

    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
});
