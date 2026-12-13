<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProdukController;
use Illuminate\Support\Facades\Route;

// Endpoint publik (tanpa token)
Route::get('produk', [ProdukController::class, 'index']);
Route::get('produk/{id}', [ProdukController::class, 'show']);
Route::post('login', [AuthController::class, 'login']);

// Endpoint terproteksi (wajib Bearer token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('produk', [ProdukController::class, 'store']);
    Route::put('produk/{id}', [ProdukController::class, 'update']);
    Route::delete('produk/{id}', [ProdukController::class, 'destroy']);
    Route::post('logout', [AuthController::class, 'logout']);
});
