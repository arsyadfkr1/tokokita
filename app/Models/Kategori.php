<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    // TODO 11: tulis juga $fillable untuk model Kategori
    protected $fillable = ['nama', 'deskripsi'];

    // TODO 12a: satu kategori punya banyak barang
    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }
}
