<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function home()
    {
        return view('welcome', [
            'var_produk' => $this->produk(),
        ]);
    }

    public function index()
    {
        return view('produk', [
            'var_produk' => $this->produk()[0],
        ]);
    }

    private function produk(): array
    {
        return [
            ['Nama' => 'Kopi', 'Harga' => 150000],
            ['Nama' => 'Teh', 'Harga' => 10000],
            ['Nama' => 'Susu', 'Harga' => 20000],
        ];
    }
}
