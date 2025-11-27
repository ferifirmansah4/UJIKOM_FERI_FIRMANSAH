<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::all();
        return view('home.pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('home.pelanggan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'NamaPelanggan' => 'required',
            'Alamat' => 'required',
            'NomorTelepon' => 'required',
        ]);

        Pelanggan::create($validated);
        return redirect()->route('pelanggan.index')->with('success','Pelanggan berhasil dibuat.');
    }

    public function show($id)
    {
        return redirect()->route('pelanggan.index');
    }

public function edit($id)
{
    $pelanggan = Pelanggan::findOrFail($id);
    return view('home.pelanggan.edit', compact('pelanggan'));
}


    public function update(Request $request, $id)
    {


        $validated = $request->validate([
            'NamaPelanggan' => 'required',
            'Alamat' => 'required',
            'NomorTelepon' => 'required',
        ]);
$pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update($validated);
        return redirect()->route('pelanggan.index')->with('success','Pelanggan berhasil diupdate.');
    }

public function destroy($id)
{
    $pelanggan = Pelanggan::findOrFail($id);
    $pelanggan->delete();

    return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus.');
}

}
