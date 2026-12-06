<?php

use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\UserManagementController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InvoiceController;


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
    
        Route::prefix('dashboard')->group(function () {
        Route::get('/overview', [DashboardController::class, 'overview']);
        Route::get('/revenue-chart', [DashboardController::class, 'revenueChart']);
        Route::get('/sales-report', [DashboardController::class, 'salesReport']);
        Route::get('/sales-by-province', [DashboardController::class, 'salesByProvince']);
        Route::get('/product-report', [DashboardController::class, 'productReport']);
        Route::get('/customer-report', [DashboardController::class, 'customerReport']);
        Route::get('/inventory-report', [DashboardController::class, 'inventoryReport']);
    });


    Route::prefix('brands')->group(function () {
        Route::get('/trashed', [BrandController::class, 'trashed']);
        Route::post('/{id}/restore', [BrandController::class, 'restore']);
        Route::delete('/{id}/force-delete', [BrandController::class, 'forceDelete']);
        Route::post('/{id}/logo', [BrandController::class, 'uploadLogo']);
        Route::delete('/{id}/logo', [BrandController::class, 'removeLogo']);
        Route::post('/bulk-delete', [BrandController::class, 'bulkDestroy']);
        Route::post('/bulk-restore', [BrandController::class, 'bulkRestore']);
        Route::post('/bulk-force-delete', [BrandController::class, 'bulkForceDelete']);
        Route::get('/', [BrandController::class, 'index']);
        Route::post('/', [BrandController::class, 'store']);
        Route::get('/{id}', [BrandController::class, 'show']);
        Route::post('/{id}', [BrandController::class, 'update']);
        Route::delete('/{id}', [BrandController::class, 'destroy']);
    });

    Route::prefix('products')->group(function () {
        Route::get('/trashed', [ProductController::class, 'trashed']);
        Route::post('/{id}/restore', [ProductController::class, 'restore']);
        Route::delete('/{id}/force-delete', [ProductController::class, 'forceDelete']);
        Route::post('/{id}/thumbnail', [ProductController::class, 'uploadThumbnail']);
        Route::delete('/{id}/thumbnail', [ProductController::class, 'removeThumbnail']);
        Route::post('/bulk-delete', [ProductController::class, 'bulkDestroy']);
        Route::post('/bulk-restore', [ProductController::class, 'bulkRestore']);
        Route::post('/bulk-force-delete', [ProductController::class, 'bulkForceDelete']);
        Route::get('/{productId}/images', [ProductImageController::class, 'index']);
        Route::post('/{productId}/images', [ProductImageController::class, 'upload']);
        Route::get('/', [ProductController::class, 'index']);
        Route::post('/', [ProductController::class, 'store']);
        Route::get('/{id}', [ProductController::class, 'show']);
        Route::post('/{id}', [ProductController::class, 'update']);
        Route::delete('/{id}', [ProductController::class, 'destroy']);
    });

    Route::prefix('product-images')->group(function () {
        Route::delete('/{imageId}', [ProductImageController::class, 'destroy']);
        Route::post('/{imageId}/replace', [ProductImageController::class, 'replace']);
        Route::post('/{imageId}/set-primary', [ProductImageController::class, 'setPrimary']);
    });

    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'index']);
        Route::get('/{id}', [OrderController::class, 'show']);
        Route::put('/{id}/status', [OrderController::class, 'updateStatus']);
    });
    Route::prefix('payments')->group(function () {
        Route::put('/{id}/mark-paid', [\App\Http\Controllers\Admin\PaymentController::class, 'markPaid']);
        Route::put('/{id}/mark-failed', [\App\Http\Controllers\Admin\PaymentController::class, 'markFailed']);
        Route::put('/{id}/refund', [\App\Http\Controllers\Admin\PaymentController::class, 'refund']);
    });
    Route::prefix('coupons')->group(function () {
        Route::get('/', [CouponController::class, 'index']);
        Route::post('/', [CouponController::class, 'store']);
        Route::get('/{id}', [CouponController::class, 'show']);
        Route::put('/{id}', [CouponController::class, 'update']);
        Route::delete('/{id}', [CouponController::class, 'destroy']);
    });
    // routes/admin.php — បន្ថែម Block នេះ
    Route::prefix('reviews')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\ReviewController::class, 'index']);
        Route::delete('/{id}', [\App\Http\Controllers\Admin\ReviewController::class, 'destroy']);
    });
    Route::post('/promotions/broadcast', [PromotionController::class, 'broadcast']);
    Route::get('/activity-logs', [ActivityLogController::class, 'index']);
    Route::get('/orders/{orderId}/invoice', [InvoiceController::class, 'download']);
});