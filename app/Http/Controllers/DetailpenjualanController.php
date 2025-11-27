<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use Illuminate\Http\Request;

class DetailPenjualanController extends Controller
{
    public function show(DetailPenjualan $detailpenjualan)
    {
        // Memuat relasi Penjualan, Pelanggan, dan Produk
        $detailpenjualan->load('penjualan.pelanggan', 'produk');


        return view('home.detailpenjualan.struk', compact('detailpenjualan'));
    }
}
