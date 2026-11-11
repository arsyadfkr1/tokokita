@extends('layouts.app')

@section('title', 'Tambah Produk - TokoKita')

@section('content')
<h2 class="mb-4">Tambah Produk Baru</h2>

<form method="POST" action="{{ route('barang.store') }}">
    {{-- TODO 3a: token keamanan form - apa yang wajib ada di sini? --}}
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">SKU</label>
        <input type="text" name="sku" class="form-control" value="{{ old('sku') }}" required>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Harga (Rp)</label>
            <input type="number" name="harga" class="form-control" min="0" value="{{ old('harga') }}" required>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">Stok</label>
            <input type="number" name="stok" class="form-control" min="0" value="{{ old('stok', 0) }}" required>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">Kategori</label>
            {{-- TODO 3b: dropdown diisi di Tugas 5 --}}
            <select name="kategori_id" class="form-select" required>
                <option value="">- pilih kategori -</option>
                {{-- TODO 5: loop $kategoris memakai @forelse --}}
                @forelse($kategoris as $k)
                    <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama }}
                    </option>
                @empty
                    <option value="">Belum ada kategori</option>
                @endforelse
            </select>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Simpan Produk</button>
    <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
