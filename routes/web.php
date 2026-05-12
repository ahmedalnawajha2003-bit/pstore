<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Front\CategoryController;
use App\Http\Controllers\Front\ProductController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\UserPreferences;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Front
Route::get('/', function () {
   return Inertia::render('Home' ,[
           'user' => Auth::user(),
       ]);
});

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');
Route::get('/pstore', [ProductController::class, 'index'])->name('pstore');
// End Front

Route::get('/language/toggle/{language}', [UserPreferences::class, 'toggleLanguage'])->name('language.toggle');

// Administration
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');
// End Administration

// Testing
// Test database connection
Route::get('/dbcheck', function () {
    try {
        DB::connection()->getPdo();

        return response()->json([
            'status' => 'success',
            'message' => 'Database connection successful!',
            'database' => DB::connection()->getDatabaseName(),
        ]);
    } catch (Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Database connection failed: '.$e->getMessage(),
        ], 500);
    }
});

// End Testing

require __DIR__.'/auth.php';
require __DIR__.'/translation.php';
