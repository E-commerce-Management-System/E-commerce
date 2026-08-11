<?php

use Illuminate\Support\Facades\Route;

Route::prefix('admin')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    // Admin routes នឹងបន្ថែមចាប់ពី Phase B3
});