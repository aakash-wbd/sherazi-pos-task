<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReportController;
use Illuminate\Support\Facades\Route;

/***********************
 * Auth Routes
 ***********************/
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

/***********************
 * Public Routes
 ***********************/
Route::apiResource('products', ProductController::class)->except(['create', 'edit']);
Route::apiResource('orders', OrderController::class)->only(['index', 'store']);

/***********************
 * Protected Routes
 ***********************/
Route::middleware('auth:sanctum')->prefix('reports')->group(function () {
    Route::get('sales-report', [ReportController::class, 'salesReport']);
    Route::get('dashboard-report', [ReportController::class, 'dashboardReport']);
});
