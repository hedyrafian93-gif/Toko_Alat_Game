<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $title = "Keranjang Belanja";
        $nama_produk = "Laptop Gaming";
        $jumlah = 2;
        $harga_satuan = 15000000;
        $total_harga = $jumlah * $harga_satuan;

        return view('cart.index', compact(
            'title',
            'nama_produk',
            'jumlah',
            'harga_satuan',
            'total_harga'
        ));
    }
}
