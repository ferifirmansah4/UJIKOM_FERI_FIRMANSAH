<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Pelanggan;
use App\Models\Produk;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualan = Penjualan::with(['pelanggan', 'produk'])->get();
        return view('home.penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        $produk = Produk::all();
        $pelanggan = Pelanggan::all();
        return view('home.penjualan.create', compact('pelanggan', 'produk'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pelanggan' => 'required',
            'id_produk' => 'required|exists:produks,id',
            'JumlahProduk' => 'required|integer|min:1',
            'Diskon' => 'nullable|numeric|min:0|max:100',
            'NominalBayar' => 'required|integer|min:0',
        ]);

        $produk = Produk::findOrFail($request->id_produk);
        $subtotal = $request->JumlahProduk * $produk->Harga;
        $total = $subtotal - ($subtotal * ($request->Diskon / 100));

        $penjualan = Penjualan::create([
            'id_pelanggan' => $request->id_pelanggan,
            'id_produk' => $request->id_produk,
            'JumlahProduk' => $request->JumlahProduk,
            'Diskon' => $request->Diskon,
            'TotalHarga' => $total,
            'NominalBayar' => $request->NominalBayar,
            'TanggalPenjualan' => now(),
        ]);

        return redirect()->route('penjualan.index')
                         ->with('success', 'Penjualan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $pelanggan = Pelanggan::all();
        return view('home.penjualan.edit', compact('penjualan', 'pelanggan'));
    }

    public function update(Request $request, $id)
    {
        $penjualan = Penjualan::findOrFail($id);

        $validated = $request->validate([
            'TanggalPenjualan' => 'required|date',
            'id_pelanggan' => 'required',
            'id_produk' => 'required|exists:produks,id',
            'JumlahProduk' => 'required|integer|min:1',
            'Diskon' => 'nullable|numeric|min:0|max:100',
            'NominalBayar' => 'required|integer|min:0',
        ]);

        $produk = Produk::findOrFail($request->id_produk);
        $subtotal = $request->JumlahProduk * $produk->Harga;
        $total = $subtotal - ($subtotal * ($request->Diskon / 100));

        $penjualan->update([
            'TanggalPenjualan' => $request->TanggalPenjualan,
            'id_pelanggan' => $request->id_pelanggan,
            'id_produk' => $request->id_produk,
            'JumlahProduk' => $request->JumlahProduk,
            'Diskon' => $request->Diskon,
            'TotalHarga' => $total,
            'NominalBayar' => $request->NominalBayar,
        ]);

        return redirect()->route('penjualan.index')
                         ->with('success', 'Penjualan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $penjualan->delete();

        return redirect()->route('penjualan.index')
                         ->with('success', 'Penjualan berhasil dihapus.');
    }

    // =========================
    // Method SHOW untuk detail penjualan
    // =========================
    public function show($id)
    {
        $penjualan = Penjualan::with(['pelanggan', 'produk'])->findOrFail($id);
        return view('home.penjualan.show', compact('penjualan'));
    }

    // =========================
    // Method STRUK untuk cetak struk
    // =========================
    public function struk($id)
    {
        $penjualan = Penjualan::with(['pelanggan', 'produk'])->findOrFail($id);
        return view('home.penjualan.struk', compact('penjualan'));
    }
}
