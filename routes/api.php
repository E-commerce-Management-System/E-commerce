<?php

use Illuminate\Support\Facades\Route;

Route::get('/ping', function () {
    return response()->json(['success' => true, 'message' => 'API is alive']);
});
require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
require __DIR__.'/customer.php';
