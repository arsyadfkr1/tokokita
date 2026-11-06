@extends('layouts.app')

@section('title', 'Katalog Produk - TokoKita')

@section('content')
    <h2 class="mb-4">Katalog Produk</h2>

    {{-- Pemakaian Alert Status (Tugas 4) --}}
    <x-alert-status type="success" message="Selamat datang di TokoKita!" />

    {{-- data dummy sementara (Sesi 2 akan diganti data asli dari database) --}}
    @php
    $barangs = [
        ['nama' => 'Kopi Arabika', 'harga' => 75000, 'stok' => 12],
        ['nama' => 'Teh Melati', 'harga' => 25000, 'stok' => 0],
        ['nama' => 'Gula Pasir 1kg', 'harga' => 18000, 'stok' => 30],
    ];
    @endphp

    <div class="row">
        {{-- TODO 3a: pakai @forelse agar array kosong bisa ditangani --}}
        @forelse($barangs as $b)
            <x-card-barang :nama="$b['nama']" :harga="$b['harga']" :stok="$b['stok']" />
        @empty
            <div class="alert alert-warning">Belum ada produk tersedia.</div>
        @endforelse
    </div>

    {{-- TODO 3b: tampilkan jumlah produk memakai count/loop --}}
    <p class="text-muted mt-3">Total produk: {{ count($barangs) }} item</p>
@endsection
