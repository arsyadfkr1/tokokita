<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

// Halaman utama diarahkan langsung ke katalog produk
Route::get('/', function () {
    return redirect()->route('barang.index');
});

Route::get('/link_produk', [ProdukController::class, 'index']);

// Tugas 1: Resource route untuk CRUD barang
Route::resource('barang', BarangController::class);

// Rute katalog lama boleh dipertahankan (P15)
Route::get('/katalog', [BarangController::class, 'index'])->name('katalog');
