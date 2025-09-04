<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Admin\ShopAddresController;
use App\Http\Controllers\Admin\ProductsController;

// صفحه اصلی سایت
Route::get('/', HomeController::class)->name('Home');

// صفحات لاگین
Route::get('/Login', [LoginController::class, "index"])->name('Login');
Route::post('/Login', [LoginController::class, "submit"])->name('Login.post');

// فقط برای کاربران وارد شده
Route::middleware('auth')->group(function () {

    // خروج از حساب کاربری
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // داشبورد مدیریت
    Route::get('/dashboard', AdminDashboardController::class)->name('Admin.dashboard');

    // مدیریت آدرس‌ها (Shop Addresses)
    Route::resource('/shop-addresses', ShopAddresController::class);

    // مدیریت محصولات
    Route::resource('/products', ProductsController::class);
});
