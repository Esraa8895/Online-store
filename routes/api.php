<?php

use App\Http\Controllers\AlertController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\StockTransactionsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});
Route::middleware('auth:api')->controller(CategoryController::class)->group(function () {
    Route::get('categories', 'index');
    Route::post('categories', 'store');
    Route::put('categories/{id}', 'update');
    Route::delete('categories/{id}', 'destroy');
});
Route::middleware('auth:api')->controller(ProductController::class)->group(function () {
    Route::get('products', 'index');
    Route::post('products', 'store');
    Route::get('products/{id}', 'show');
    Route::put('products/{id}', 'update');
    Route::delete('products/{id }', 'destroy');
});

Route::middleware('auth:api')->controller(StockTransactionsController::class)->group(function () {
    Route::post('stock/in', 'stockIn');
    Route::post('stock/out', 'stockOut');
    Route::get('stock/history/{id}', 'history');
});

Route::middleware('auth:api')->controller(AlertController::class)->group(function () {
    Route::get('alerts/low-stock', 'lowStock');
    Route::post('alerts/close/{id}', 'close');
});
Route::middleware('auth:api')->controller(ReportsController::class)->group(function () {
    Route::get('reports/stock-levels', 'stockLevels');
    Route::get('reports/low-or-out-of-stock', 'lowOrOutOfStock');
    Route::get('reports/product-history', 'productHistory');
});

