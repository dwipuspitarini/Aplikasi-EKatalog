<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// ================= PEMBELI =================

Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/produk/{product}', [ProductController::class, 'show'])
    ->name('public.products.show');
Route::get('/hubungi', function () { return view('products.public.hubungi');})
    ->name('hubungi');
Route::get('/katalog', [ProductController::class, 'katalog'])
    ->name('products.katalog');


// ================= AUTH =================
// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ================= ADMIN =================
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('admin.home');
    Route::resource('/products', ProductController::class)->except(['index', 'show']);
    Route::get('/akun', [AkunController::class, 'index'])->name('akun');
    Route::resource('/products', ProductController::class);


    
});

