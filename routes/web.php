<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PimpinanController;
use Illuminate\Support\Facades\Route;

// --- Public / Guest Routes ---
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');
Route::view('/kontak', 'pages.contact')->name('kontak');
Route::post('/kontak', [ProductController::class, 'storeContact'])->name('contact.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// --- Authenticated Shared Routes ---
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Detailed Invoice/Order view (Accessible by Owner / Admin / Pimpinan via Controller checks)
    Route::get('/order/{id}', [OrderController::class, 'show'])->name('orders.show');
});

// --- Customer Specific Routes ---
Route::middleware(['auth'])->group(function () {
    // Shopping Cart actions
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    
    // Checkout & Orders
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/store', [OrderController::class, 'store'])->name('checkout.store');
    Route::post('/order/{id}/upload-proof', [OrderController::class, 'uploadProof'])->name('orders.upload_proof');
    Route::get('/orders', [OrderController::class, 'customerOrders'])->name('customer.orders');
});

// --- Admin Only Routes ---
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Admin Products CRUD
    Route::get('/admin/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/admin/products/create', [AdminController::class, 'createProduct'])->name('admin.products.create');
    Route::post('/admin/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::get('/admin/products/{id}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
    Route::put('/admin/products/{id}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/admin/products/{id}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
    
    // Admin Order Management
    Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::post('/admin/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.status');
    
    // Admin Sales Reports
    Route::get('/admin/report', [AdminController::class, 'report'])->name('admin.report');

    // Admin Contact Messages
    Route::get('/admin/contacts', [AdminController::class, 'contacts'])->name('admin.contacts');
    Route::delete('/admin/contacts/{id}', [AdminController::class, 'deleteContact'])->name('admin.contacts.delete');

    // Admin Customers (Pelanggan)
    Route::get('/admin/customers', [AdminController::class, 'customers'])->name('admin.customers');
});

// --- Pimpinan Only Routes ---
Route::middleware(['auth', 'pimpinan'])->group(function () {
    Route::get('/pimpinan', [PimpinanController::class, 'dashboard'])->name('pimpinan.dashboard');
    Route::get('/pimpinan/report', [PimpinanController::class, 'report'])->name('pimpinan.report');
});
