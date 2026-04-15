<?php

use Illuminate\Support\Facades\Route;
use Modules\Recommendation\Controllers\RecommendationController;

Route::middleware('web')->group(function () {
    Route::get('/recommendations/{productId?}', [RecommendationController::class, 'index'])->name('recommendations.index');
    Route::get('/admin/recommendations', [\Modules\Recommendation\Controllers\AdminRecommendationController::class, 'index'])
        ->middleware(['auth', 'admin'])
        ->name('admin.recommendations');
});
