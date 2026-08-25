<?php

use App\Http\Controllers\Customer\AddressController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\PaymentController;
use App\Http\Controllers\Customer\WishlistController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\CouponController;
use App\Http\Controllers\Customer\ReviewController;
use App\Http\Controllers\Customer\NotificationController;
use App\Http\Controllers\Customer\InvoiceController;

Route::prefix('customer')->middleware(['auth:sanctum'])->group(function () {
    Route::prefix('wishlist')->group(function () {
        Route::get('/', [WishlistController::class, 'index']);
        Route::post('/', [WishlistController::class, 'store']);
        Route::post('/toggle', [WishlistController::class, 'toggle']);
        Route::delete('/{productId}', [WishlistController::class, 'destroy']);
    });

    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'show']);
        Route::post('/', [CartController::class, 'store']);
        Route::post('/clear', [CartController::class, 'clear']);
        Route::put('/{itemId}', [CartController::class, 'update']);
        Route::delete('/{itemId}', [CartController::class, 'destroy']);
    });

    Route::prefix('addresses')->group(function () {
        Route::get('/', [AddressController::class, 'index']);
        Route::post('/', [AddressController::class, 'store']);
        Route::put('/{id}', [AddressController::class, 'update']);
        Route::delete('/{id}', [AddressController::class, 'destroy']);
        Route::post('/{id}/set-default', [AddressController::class, 'setDefault']);
    });

    Route::prefix('orders')->group(function () {
    Route::get('/', [OrderController::class, 'index']);
    Route::post('/', [OrderController::class, 'store'])->middleware('throttle:checkout');
    Route::get('/{orderId}', [OrderController::class, 'show']);
    Route::post('/{orderId}/cancel', [OrderController::class, 'cancel']);
});

    Route::prefix('payments')->group(function () {
        Route::post('/', [PaymentController::class, 'initiate']);
        Route::get('/order/{orderId}', [PaymentController::class, 'show']);
    });
    Route::prefix('coupon')->group(function () {
        Route::post('/apply', [CouponController::class, 'apply']);
        Route::post('/remove', [CouponController::class, 'remove']);
    });
    Route::prefix('reviews')->group(function () {
        Route::post('/', [ReviewController::class, 'store']);
        Route::put('/{id}', [ReviewController::class, 'update']);
        Route::delete('/{id}', [ReviewController::class, 'destroy']);
    });
        Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::put('/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::put('/mark-all-read', [NotificationController::class, 'markAllAsRead']);
    });
    Route::get('/orders/{orderId}/invoice', [InvoiceController::class, 'download']);
    
    });