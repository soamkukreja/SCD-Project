<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\OrderApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Categories API
Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryApiController::class, 'index']);
    Route::get('/{category}', [CategoryApiController::class, 'show']);
    Route::post('/', [CategoryApiController::class, 'store']);
    Route::put('/{category}', [CategoryApiController::class, 'update']);
    Route::delete('/{category}', [CategoryApiController::class, 'destroy']);
});

// Products API
Route::prefix('products')->group(function () {
    Route::get('/', [ProductApiController::class, 'index']);
    Route::get('/{product}', [ProductApiController::class, 'show']);
    Route::get('/category/{category}', [ProductApiController::class, 'getByCategory']);
    Route::post('/', [ProductApiController::class, 'store']);
    Route::put('/{product}', [ProductApiController::class, 'update']);
    Route::delete('/{product}', [ProductApiController::class, 'destroy']);
    Route::get('/search/{query}', [ProductApiController::class, 'search']);
});

// Orders API
Route::prefix('orders')->group(function () {
    Route::get('/', [OrderApiController::class, 'index']);
    Route::get('/{order}', [OrderApiController::class, 'show']);
    Route::post('/', [OrderApiController::class, 'store']);
    Route::put('/{order}/status', [OrderApiController::class, 'updateStatus']);
    Route::delete('/{order}', [OrderApiController::class, 'destroy']);
});
