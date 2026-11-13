<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // dari P15 (sudah jadi)
        // TODO 13: ambil semua barang beserta kategorinya (relasi)
        $barangs = Barang::with('kategori')->get();
        return view('barang.index', compact('barangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // TODO 2a: ambil semua kategori untuk dropdown
        $kategoris = Kategori::all();
        // TODO 2b: return view('barang.create', compact('kategoris'));
        return view('barang.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // TODO 2c: (diisi di Tugas 4)
        // TODO 4a: ambil SEMUA input sekaligus (mass assignment)
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'sku' => ['required', 'max:30', 'unique:barangs'],
            'harga' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ], [
            // pesan kustom per aturan
            'nama.required' => 'Nama produk wajib diisi.',
            'nama.max' => 'Nama produk maksimal 100 karakter.',
            'sku.required' => 'SKU wajib diisi.',
            'sku.unique' => 'SKU ini sudah dipakai produk lain.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh negatif.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka.',
            'stok.min' => 'Stok tidak boleh negatif.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak tersedia.',
        ], [
            // alias nama field agar pesan lebih ramah
            'nama' => 'Nama Produk',
            'sku' => 'SKU',
            'kategori_id' => 'Kategori',
        ]);
        // TODO 4b: simpan lewat Model (butuh $fillable dari P15!)
        Barang::create($data); // hanya data yang lolos validasi yang disimpan
        // TODO 4c: kembali ke daftar sambil membawa pesan sukses (flash session)
        return redirect()->route('barang.index')->with('sukses', 'Produk berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Barang $barang)
    {
        return redirect()->route('barang.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        // TODO 2d: ambil kategori + kirim $barang & $kategoris ke view edit
        $kategoris = Kategori::all();
        return view('barang.edit', compact('barang', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        // TODO 2e: (diisi di Tugas 6)
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'sku' => [
                'required',
                'max:30',
                Rule::unique('barangs')->ignore($barang->id),
            ],
            'harga' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ], [
            // pesan kustom per aturan
            'nama.required' => 'Nama produk wajib diisi.',
            'nama.max' => 'Nama produk maksimal 100 karakter.',
            'sku.required' => 'SKU wajib diisi.',
            'sku.unique' => 'SKU ini sudah dipakai produk lain.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh negatif.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka.',
            'stok.min' => 'Stok tidak boleh negatif.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak tersedia.',
        ], [
            // alias nama field agar pesan lebih ramah
            'nama' => 'Nama Produk',
            'sku' => 'SKU',
            'kategori_id' => 'Kategori',
        ]);

        $barang->update($data);
        return redirect()->route('barang.index')
            ->with('sukses', 'Produk berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        // TODO 2f: (diisi di Tugas 7)
        // TODO 7a: hapus data dari database
        $barang->delete();
        // TODO 7b: redirect + pesan 'Produk berhasil dihapus!'
        return redirect()->route('barang.index')
            ->with('sukses', 'Produk berhasil dihapus!');
    }
}
