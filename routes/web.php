<?php
// routes/web.php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Cashier\DashboardController as CashierDashboard;
use App\Http\Controllers\Cashier\PosController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication routes dari Breeze
require __DIR__ . '/auth.php';

// Redirect setelah login berdasarkan role
Route::get('/dashboard', function () {
    $user = auth()->user();

    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'cashier' => redirect()->route('cashier.dashboard'),
        'customer' => redirect()->route('customer.dashboard'),
        default => redirect()->route('home')
    };
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Pending Orders & Payment Confirmation
    Route::get('/pending-orders', [AdminDashboard::class, 'pendingOrders'])->name('pending-orders');
    Route::post('/pending-orders/{id}/confirm', [AdminDashboard::class, 'confirmPayment'])->name('pending-orders.confirm');
    Route::post('/pending-orders/{id}/cancel', [AdminDashboard::class, 'cancelOrder'])->name('pending-orders.cancel');

    // Category Management
    Route::resource('categories', CategoryController::class);

    // Product Management
    Route::resource('products', ProductController::class);
    Route::post('products/{product}/update-stock', [ProductController::class, 'updateStock'])->name('products.update-stock');

    // User Management
    Route::resource('users', UserController::class);
    Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

    // Promotion Management
    Route::resource('promotions', PromotionController::class);
    Route::patch('promotions/{promotion}/toggle-status', [PromotionController::class, 'toggleStatus'])->name('promotions.toggle-status');

    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('reports/export-pdf', [ReportController::class, 'exportPDF'])->name('reports.export-pdf');
    Route::get('reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export-excel');

    // Settings
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});

// Cashier Routes
Route::middleware(['auth', 'role:cashier'])->prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/dashboard', [CashierDashboard::class, 'index'])->name('dashboard');

    // Pending Orders & Payment Confirmation
    Route::get('/pending-orders', [CashierDashboard::class, 'pendingOrders'])->name('pending-orders');
    Route::post('/pending-orders/{id}/confirm', [CashierDashboard::class, 'confirmPayment'])->name('pending-orders.confirm');
    Route::post('/pending-orders/{id}/cancel', [CashierDashboard::class, 'cancelOrder'])->name('pending-orders.cancel');

    // POS
    Route::get('pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('pos/scan', [PosController::class, 'scanBarcode'])->name('pos.scan');
    Route::post('pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
    Route::get('pos/receipt/{transaction}', [PosController::class, 'receipt'])->name('pos.receipt');

    // Transaction History
    Route::get('transactions', [PosController::class, 'transactions'])->name('transactions');
    Route::get('transactions/{transaction}', [PosController::class, 'showTransaction'])->name('transactions.show');

    // Reports
    Route::get('reports', [CashierDashboard::class, 'reports'])->name('reports');
    Route::get('reports/download', [CashierDashboard::class, 'downloadReport'])->name('reports.download');
    Route::get('reports/excel', [CashierDashboard::class, 'downloadExcel'])->name('reports.excel');
});

// Customer Routes
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');

    // Products
    Route::get('/products', [CustomerController::class, 'products'])->name('products');
    Route::get('/products/{id}', [CustomerController::class, 'productShow'])->name('product.show');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    // Checkout
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/process', [CartController::class, 'processCheckout'])->name('checkout.process');

    // Direct Checkout - IMPORTANT: specific routes MUST come before parameterized routes
    Route::get('/checkout/direct', [CartController::class, 'directCheckoutView'])->name('checkout.direct.view');
    Route::post('/checkout/direct/process', [CartController::class, 'processDirectCheckout'])->name('checkout.direct.process');
    Route::post('/checkout/direct/{id}', [CartController::class, 'directCheckout'])->name('checkout.direct');

    // Orders
    Route::get('/orders', [CustomerController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [CustomerController::class, 'orderShow'])->name('order.show');
    Route::get('/orders/{id}/receipt', [CustomerController::class, 'orderReceipt'])->name('order.receipt');
});

// Profile routes (untuk semua role)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
