<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductImageController;
use App\Http\Controllers\ProductOptionController;
use App\Http\Controllers\OptionController;
use App\Http\Controllers\OptionItemController;
use App\Http\Controllers\GuestController;

Route::get('/', [GuestController::class, 'index']);
Route::get('/detail/{product}', [GuestController::class, 'detail']);

Route::get('/product-data', [ProductController::class, 'data']);
Route::view('/checkout', 'checkout');      

Route::middleware(['auth'])->group(function () {
    Route::resource('/category', CategoryController::class);
    Route::resource('/product', ProductController::class);
    Route::resource('/product-image', ProductImageController::class);
    Route::resource('/product-option', ProductOptionController::class);
    Route::resource('/option', OptionController::class);
    Route::resource('/option-item', OptionItemController::class);
});
    
    
    
Route::get('/dashboard',function(){
    return view('admin.index');
});
Route::get('/product',function(){
    return view('admin.product');
});
Route::get('/category',function(){
    return view('admin.category');
});