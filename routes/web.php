<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman utama diarahkan ke kelola produk (jika belum login, middleware auth akan mengarahkan ke /login)
Route::get('/', function () {
    return redirect()->route('barang.index');
});

// Tugas 7: Kunci SEMUA rute kelola barang: hanya yang login boleh masuk
Route::resource('barang', BarangController::class)
    ->middleware('auth');

// Katalog dibaca pembeli (publik) - tetap terbuka untuk guest:
Route::get('/katalog', [BarangController::class, 'index'])->name('katalog');

// Dashboard Breeze
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profil Pengguna Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
