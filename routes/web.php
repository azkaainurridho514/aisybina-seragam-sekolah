<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductImageController;
use App\Http\Controllers\ProductOptionController;
use App\Http\Controllers\OptionController;
use App\Http\Controllers\OptionItemController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductGuestController;

Route::get('/', [GuestController::class, 'index'])->name('index');
Route::get('/detail/{product}', [GuestController::class, 'detail'])->name('detail');

Route::get('/product-data', [ProductGuestController::class, 'data']);
Route::view('/checkout', 'checkout');      

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('/categories', CategoryController::class);
    Route::resource('/products', ProductController::class)->except(['create', 'edit']);
    Route::resource('/product-image', ProductImageController::class);
    Route::resource('/product-option', ProductOptionController::class);
    Route::resource('/option', OptionController::class);
    Route::resource('/option-item', OptionItemController::class);
});
    
    
Route::get('/login-admin-aisybina', [AuthController::class, 'index'])->middleware(['guest']);  
Route::post('/login', [AuthController::class, 'login']);  