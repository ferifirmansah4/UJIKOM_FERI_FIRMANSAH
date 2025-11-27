<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::latest()->paginate(10);
        return view('home.produk.index', compact('produk'));
    }

    public function create()
    {
        return view('home.produk.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'NamaProduk' => 'required',
            'Harga'      => 'required|numeric',
            'Stok'       => 'required|integer',
        ]);

        Produk::create($validated);

        return redirect()->route('produk.index')->with('success','Produk berhasil dibuat.');
    }

    public function edit($id)
    {
        $produk = produk::findOrFail($id);
        return view('home.produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'NamaProduk' => 'required',
            'Harga'      => 'required|numeric',
            'Stok'       => 'required|integer',
        ]);

        $produk = produk::findOrFail($id);
        $produk->update($validated);
        return redirect()->route('produk.index')->with('success','Produk berhasil diupdate.');
    }

    public function destroy($id)
    {
        $produk = produk::findOrFail($id);
        $produk->delete();
        return redirect()->route('produk.index')->with('success','Produk berhasil dihapus.');
    }
}
