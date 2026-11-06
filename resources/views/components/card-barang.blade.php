@props(['nama', 'harga', 'stok' => 0, 'kategori' => '-'])
<div class="col-md-4 mb-3">
    <div class="card h-100 shadow-sm">
        <div class="card-body">
            {{-- Tampilkan nama produk --}}
            <h5 class="card-title">{{ $nama }}</h5>
            {{-- Tampilkan kategori --}}
            <div>
                <small class="text-muted">{{ $kategori }}</small>
            </div>
            {{-- Tampilkan harga dalam format Rupiah --}}
            <p class="card-text text-success mt-2">Rp {{ number_format($harga, 0, ',', '.') }}</p>
            {{-- Tampilkan stok --}}
            <span class="badge {{ $stok > 0 ? 'bg-success' : 'bg-danger' }}">
                {{ $stok > 0 ? 'Stok: ' . $stok : 'HABIS' }}
            </span>
        </div>
    </div>
</div>
