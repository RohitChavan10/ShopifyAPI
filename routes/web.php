<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopifyController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');

     Route::post('/products', [ProductController::class, 'store']);
    Route::post('/sync-products', [ShopifyController::class, 'syncProducts']);
    Route::apiResource('products', ProductController::class);

    //Product Route
    //Route::resource('products',ProductController::class)->only(['store','index','create','destroy']);

});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
