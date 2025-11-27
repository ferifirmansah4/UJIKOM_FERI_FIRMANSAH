<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Penjualan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPelanggan = Pelanggan::count();
        $totalProduk = Produk::count();
        $totalStok = Produk::sum('Stok');
        $totalPenjualan = Penjualan::count();
        $totaljumlah = Penjualan::sum('JumlahProduk');

        return view('home.dashboard', compact(
            'totalPelanggan',
            'totalProduk',
            'totalStok',
            'totalPenjualan',
            'totaljumlah'
        ));
    }
}
