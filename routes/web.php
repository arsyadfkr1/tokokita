<?php

use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProdukController::class, 'home'])->name('home');

Route::get('/link_produk', [ProdukController::class, 'index']);

Route::get('/katalog', function () {
    return view('barang.index');
})->name('katalog');
