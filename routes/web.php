<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\AdminLoginController; 

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- CÁC ROUTE CÔNG KHAI (CHO KHÁCH) ---
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/products', [PageController::class, 'products'])->name('products.index');
Route::get('/product/{id}', [PageController::class, 'show'])->name('products.show');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/dashboard', function () {
    return redirect()->route('home');
})->name('dashboard');


// --- ROUTE GIỎ HÀNG & THANH TOÁN ---
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'placeOrder'])->name('checkout.place_order');
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');


// --- CÁC ROUTE ĐĂNG NHẬP (CỦA BREEZE - Dành cho Khách hàng/User) ---
require __DIR__.'/auth.php';


// =========================================================================
// == PHẦN QUẢN TRỊ VIÊN (ADMIN) ==
// =========================================================================

// --- ROUTE ADMIN KHÔNG CẦN ĐĂNG NHẬP ---
Route::prefix('admin')->group(function () {
    Route::get('login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('login', [AdminLoginController::class, 'login'])->name('admin.login.submit');
    Route::post('logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
});


// --- ROUTE ADMIN CẦN ĐĂNG NHẬP (Bảo vệ bằng auth:admin) ---
Route::middleware('auth:admin')->prefix('admin')->group(function () {
    
    // 1. Dashboard: Tự động chuyển hướng sang trang Đơn hàng
    Route::get('/', function () {
        return redirect()->route('admin.orders.index'); 
    })->name('admin.dashboard'); 

    // 2. Quản lý Sản phẩm
    Route::get('/products', [ProductController::class, 'index'])->name('admin.products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('admin.products.destroy');
    
    // 3. Quản lý Danh mục 
    Route::resource('categories', CategoryController::class)->names('admin.categories'); 

    // 4. Quản lý Đơn hàng
    Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('admin.orders.show');
    Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.update_status');
    
    // 5. Trang Success
    Route::get('/success', [ProductController::class, 'showSuccess'])->name('admin.success');
});
