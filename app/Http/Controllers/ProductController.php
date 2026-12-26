<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    public function index()
    {
        $namaMenu = 'Daftar Produk';

        $products = [
            ['nama' => 'Roti', 'stok' => 10],
            ['nama' => 'Ayam', 'stok' => 3],
            ['nama' => 'Ikan', 'stok' => 0],
        ];

        return view('product.index', [
            'namaMenu' => $namaMenu,
            'products' => $products,
        ]);
    }
}
