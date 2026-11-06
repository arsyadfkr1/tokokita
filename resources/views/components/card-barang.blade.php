@props(['nama', 'harga', 'stok' => 0, 'kategori' => '-'])
<div class="col-md-4 mb-3">
    <div class="card h-100 shadow-sm">
        <div class="card-body">
            {{-- TODO 2a: tampilkan nama produk (props 'nama') --}}
            <h5 class="card-title">{{ $nama }}</h5>
            <div>
                <small class="text-muted">{{ $kategori }}</small>
            </div>
            {{-- TODO 2b: tampilkan harga dalam format Rupiah --}}
            <p class="card-text text-success mt-2">Rp {{ number_format($harga, 0, ',', '.') }}</p>
            {{-- TODO 2c: tampilkan stok; bila 0 tampilkan teks 'HABIS' --}}
            <span class="badge {{ $stok > 0 ? 'bg-success' : 'bg-danger' }}">
                {{ $stok > 0 ? 'Stok: ' . $stok : 'HABIS' }}
            </span>
        </div>
    </div>
</div>
