<?php

use App\Http\Controllers\Customer\PublicCategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function () {
    return response()->json(['success' => true, 'message' => 'API is alive']);
});

Route::prefix('categories')->group(function () {
    Route::get('/', [PublicCategoryController::class, 'index']);
    Route::get('/{slug}', [PublicCategoryController::class, 'show']);
});

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
require __DIR__.'/customer.php';