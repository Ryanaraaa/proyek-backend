<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;

// Ini akan secara otomatis membuat endpoint:
// GET /api/products
// POST /api/products
// GET /api/products/{product}
// PUT/PATCH /api/products/{product}
// DELETE /api/products/{product}
Route::apiResource('products', ProductController::class);