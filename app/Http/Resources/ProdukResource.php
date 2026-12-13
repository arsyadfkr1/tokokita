<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transformasi model Barang menjadi format JSON API yang aman dan konsisten.
 */
class ProdukResource extends JsonResource
{
    /**
     * Ubah resource menjadi array representasi JSON.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'kategori_id' => $this->kategori_id,
            'nama'        => $this->nama,
            'sku'         => $this->sku,
            'harga'       => (int) $this->harga,
            'stok'        => (int) $this->stok,
            'kategori'    => $this->kategori?->nama,
        ];
    }
}
