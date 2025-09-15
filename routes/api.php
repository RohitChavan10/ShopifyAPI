<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopifyController;
use Illuminate\Support\Facades\Route;

    Route::post('/sync-products', [ShopifyController::class, 'syncProducts']);
    Route::apiResource('products', ProductController::class);
  //  Route::post('/products', [ProductController::class, 'store'])->name('products.store');