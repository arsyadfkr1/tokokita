<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        // TODO 13: ambil semua barang beserta kategorinya (relasi)
        $barangs = Barang::with('kategori')->get();
        return view('barang.index', compact('barangs'));
    }
}
