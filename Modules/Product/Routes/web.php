<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Controllers\ProductController;

Route::middleware('web')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('home');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('product.show');
});
