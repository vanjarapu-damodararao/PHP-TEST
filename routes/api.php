<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ShopController;
use App\Http\Controllers\Api\ProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Authentication Routes
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/validate-token', [AuthController::class, 'validateToken']);
Route::get('/auth/me', [AuthController::class, 'me']);

// Shop API Routes
Route::get('/shop', [ShopController::class, 'index']);
Route::get('/shop/category/{categoryId}', [ShopController::class, 'getByCategory']);

// Product API Routes
Route::get('/products/{identifier}', [ProductController::class, 'show']);

// Health check
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'Assessment API is running'
    ]);
});
