<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $title = "Detail Order";
        $order_id = "ORD001";
        $nama_customer = "Sukro Yo";
        $total_bayar = 30000000;
        $status = "Diproses";

        return view('order.index', compact(
            'title',
            'order_id',
            'nama_customer',
            'total_bayar',
            'status'
        ));
    }
}
