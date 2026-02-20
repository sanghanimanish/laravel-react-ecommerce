<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminProductController;

Route::post('/register', [AuthController::class,'register']);
Route::post('/login', [AuthController::class,'login']);

Route::get('/products', [ProductController::class,'index']);

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/cart/add', [CartController::class,'add']);
    Route::get('/cart', [CartController::class,'view']);
    Route::post('/checkout', [OrderController::class,'checkout']);

    Route::middleware('admin')->group(function(){
        Route::post('/admin/products', [AdminProductController::class,'store']);
        Route::put('/admin/products/{id}', [AdminProductController::class,'update']);
        Route::delete('/admin/products/{id}', [AdminProductController::class,'destroy']);
    });
});