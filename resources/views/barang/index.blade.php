@extends('layouts.app')

@section('title', 'Katalog Produk - TokoKita')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Katalog Produk</h2>
        <a href="{{ route('barang.create') }}" class="btn btn-primary">+ Tambah Produk</a>
    </div>

    {{-- Alert pesan flash dari controller (Tugas 4) --}}
    @if (session('sukses'))
        <x-alert-status type="success" :message="session('sukses')" />
    @endif

    <div class="row">
        {{-- TODO 3a: pakai @forelse agar array kosong bisa ditangani --}}
        @forelse($barangs as $b)
            <x-card-barang :nama="$b->nama" :harga="$b->harga"
                :stok="$b->stok" :kategori="$b->kategori->nama">
                
                {{-- di dalam view daftar (index.blade.php) - Tugas 7 --}}
                <div class="d-flex gap-2">
                    <a href="{{ route('barang.edit', $b->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('barang.destroy', $b->id) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </div>
            </x-card-barang>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">Belum ada produk tersedia.</div>
            </div>
        @endforelse
    </div>

    {{-- TODO 3b: tampilkan jumlah produk memakai $loop->count / count --}}
    <p class="text-muted mt-3">Total produk: {{ count($barangs) }} item</p>
@endsection
