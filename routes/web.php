<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProdukController::class, 'home'])->name('home');

Route::get('/link_produk', [ProdukController::class, 'index']);

// Sesi 3 (Tugas 13): Rute mengarah ke BarangController
Route::get('/katalog', [BarangController::class, 'index'])->name('katalog');
