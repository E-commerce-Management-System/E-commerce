<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/users', [UserManagementController::class, 'index']);
    Route::get('/users/{user}', [UserManagementController::class, 'show']);
    Route::put('/users/{user}/role', [UserManagementController::class, 'assignRole']);
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy']);

    Route::prefix('categories')->group(function () {
        Route::get('/trashed', [CategoryController::class, 'trashed']);
        Route::post('/{id}/restore', [CategoryController::class, 'restore']);
        Route::delete('/{id}/force-delete', [CategoryController::class, 'forceDelete']);
        Route::post('/{id}/image', [CategoryController::class, 'uploadImage']);
        Route::delete('/{id}/image', [CategoryController::class, 'removeImage']);

        Route::post('/bulk-delete', [CategoryController::class, 'bulkDestroy']);
        Route::post('/bulk-restore', [CategoryController::class, 'bulkRestore']);
        Route::post('/bulk-force-delete', [CategoryController::class, 'bulkForceDelete']);

        Route::get('/', [CategoryController::class, 'index']);
        Route::post('/', [CategoryController::class, 'store']);
        Route::get('/{id}', [CategoryController::class, 'show']);
        Route::post('/{id}', [CategoryController::class, 'update']);
        Route::delete('/{id}', [CategoryController::class, 'destroy']);
    });
});