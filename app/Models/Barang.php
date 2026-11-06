<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'sku', 'harga', 'stok', 'kategori_id'];

    // TODO 12b: satu barang milik satu kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
