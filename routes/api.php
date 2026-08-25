<?php

use App\Http\Controllers\Customer\PublicBrandController;
use App\Http\Controllers\Customer\PublicCategoryController;
use App\Http\Controllers\Customer\PublicProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\ReviewController as PublicReviewController;
use App\Http\Controllers\PingController;


Route::get('/ping', PingController::class);

Route::prefix('categories')->group(function () {
    Route::get('/menu', [PublicCategoryController::class, 'menu']);
    Route::get('/', [PublicCategoryController::class, 'index']);
    Route::get('/{slug}', [PublicCategoryController::class, 'show']);
});

Route::prefix('brands')->group(function () {
    Route::get('/', [PublicBrandController::class, 'index']);
    Route::get('/{slug}', [PublicBrandController::class, 'show']);
});

Route::prefix('products')->group(function () {
    Route::get('/', [PublicProductController::class, 'index']);
    Route::get('/{slug}', [PublicProductController::class, 'show']);
});
Route::get('/products/{productId}/reviews', [PublicReviewController::class, 'index']);

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
require __DIR__.'/customer.php';