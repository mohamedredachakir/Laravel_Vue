<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return response()->json([
        'message' => 'Connected to Laravel API',
        'status' => 'operational',
        'database' => config('database.default')
    ]);
});
