@extends('layouts.app')

@section('title', 'Katalog Produk - TokoKita')

@section('content')
    <h2 class="mb-4">Katalog Produk</h2>

    {{-- Alert pesan status --}}
    <x-alert-status type="success" message="Selamat datang di TokoKita!" />

    <div class="row">
        {{-- Menggunakan data asli dari database melalui Controller & Eloquent --}}
        @forelse($barangs as $b)
            <x-card-barang :nama="$b->nama" :harga="$b->harga"
                :stok="$b->stok" :kategori="$b->kategori->nama" />
        @empty
            <div class="alert alert-warning">Belum ada produk tersedia.</div>
        @endforelse
    </div>

    <p class="text-muted mt-3">Total produk: {{ count($barangs) }} item</p>
@endsection
