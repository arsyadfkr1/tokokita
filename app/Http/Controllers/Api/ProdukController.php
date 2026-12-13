<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProdukResource;
use App\Models\Barang;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * RESTful API Controller untuk mengelola produk (model Barang) pada TokoKita.
 */
class ProdukController extends Controller
{
    /**
     * Tampilkan seluruh daftar produk beserta nama kategorinya (publik).
     */
    public function index(): JsonResponse
    {
        $barangs = Barang::with('kategori')->get();

        return response()->json([
            'status'  => 'sukses',
            'message' => 'Daftar produk berhasil diambil.',
            'data'    => ProdukResource::collection($barangs),
        ], 200);
    }

    /**
     * Simpan produk baru ke database setelah melewati validasi server-side.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $this->validateProduk($request);
        $barang = Barang::create($data)->load('kategori');

        return response()->json([
            'status'  => 'sukses',
            'message' => 'Produk berhasil ditambahkan.',
            'data'    => new ProdukResource($barang),
        ], 201);
    }

    /**
     * Tampilkan detail satu produk berdasarkan ID (publik).
     */
    public function show(string $id): JsonResponse
    {
        $barang = Barang::with('kategori')->find($id);

        if (!$barang) {
            return $this->notFoundResponse();
        }

        return response()->json([
            'status'  => 'sukses',
            'message' => 'Detail produk berhasil diambil.',
            'data'    => new ProdukResource($barang),
        ], 200);
    }

    /**
     * Perbarui data produk berdasarkan ID (mempertahankan keunikan SKU milik sendiri).
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return $this->notFoundResponse();
        }

        $data = $this->validateProduk($request, $barang->id);
        $barang->update($data);
        $barang->load('kategori');

        return response()->json([
            'status'  => 'sukses',
            'message' => 'Produk berhasil diperbarui.',
            'data'    => new ProdukResource($barang),
        ], 200);
    }

    /**
     * Hapus produk berdasarkan ID dari database.
     */
    public function destroy(string $id): JsonResponse
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return $this->notFoundResponse();
        }

        $barang->delete();

        return response()->json([
            'status'  => 'sukses',
            'message' => 'Produk berhasil dihapus.',
            'data'    => null,
        ], 200);
    }

    /**
     * Validasi input produk secara terpusat untuk store dan update.
     *
     * @return array<string, mixed>
     */
    private function validateProduk(Request $request, ?int $ignoreId = null): array
    {
        $skuUniqueRule = Rule::unique('barangs', 'sku');
        if ($ignoreId !== null) {
            $skuUniqueRule->ignore($ignoreId);
        }

        return $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'nama'        => ['required', 'string', 'min:3', 'max:100'],
            'sku'         => ['required', 'string', 'max:30', $skuUniqueRule],
            'harga'       => ['required', 'integer', 'min:0'],
            'stok'        => ['required', 'integer', 'min:0'],
        ], [
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists'   => 'Kategori yang dipilih tidak tersedia.',
            'nama.required'        => 'Nama produk wajib diisi.',
            'nama.min'             => 'Nama produk minimal 3 karakter.',
            'nama.max'             => 'Nama produk maksimal 100 karakter.',
            'sku.required'         => 'SKU wajib diisi.',
            'sku.max'              => 'SKU maksimal 30 karakter.',
            'sku.unique'           => 'SKU ini sudah dipakai produk lain.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.integer'        => 'Harga harus berupa angka.',
            'harga.min'            => 'Harga tidak boleh negatif.',
            'stok.required'        => 'Stok wajib diisi.',
            'stok.integer'         => 'Stok harus berupa angka.',
            'stok.min'             => 'Stok tidak boleh negatif.',
        ], [
            'kategori_id' => 'Kategori',
            'nama'        => 'Nama Produk',
            'sku'         => 'SKU',
            'harga'       => 'Harga',
            'stok'        => 'Stok',
        ]);
    }

    /**
     * Respons standar HTTP 404 saat data produk tidak ditemukan.
     */
    private function notFoundResponse(): JsonResponse
    {
        return response()->json([
            'status'  => 'gagal',
            'message' => 'Produk tidak ditemukan.',
            'data'    => null,
        ], 404);
    }
}
