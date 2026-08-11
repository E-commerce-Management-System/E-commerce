<?php

use Illuminate\Support\Facades\Route;

Route::prefix('customer')->middleware(['auth:sanctum'])->group(function () {
    // Customer routes នឹងបន្ថែមចាប់ពី Phase B3
});