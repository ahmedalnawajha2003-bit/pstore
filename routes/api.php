<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\Vendor\ProductController as VendorProductController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Products API endpoint
Route::get('/products', [ProductController::class, 'index'])->name('api.products.index');

Route::apiResource('/vendor/products', VendorProductController::class)
    ->names('api.vendor.products');

// Cart API endpoints - no authentication required for testing
Route::prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'index']);
    Route::post('/', [CartController::class, 'store']);
    Route::put('/{product_id}', [CartController::class, 'update']);
    Route::delete('/{product_id}', [CartController::class, 'destroy']);
});
Route::post('/orders', [OrderController::class, 'store']);
