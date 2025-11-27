@extends('layouts.master')

@section('content')
<div class="content-wrapper p-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>Data Penjualan</h3>
        <a href="{{ route('penjualan.create') }}" class="btn btn-primary">+ Tambah Penjualan</a>
    </div>


    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Tanggal Penjualan</th>
                <th>Pelanggan</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Diskon</th>
                <th>Total</th>
                <th>Nominal Bayar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penjualan as $pj)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $pj->TanggalPenjualan }}</td>
                    <td>{{ $pj->pelanggan->NamaPelanggan }}</td>
                    <td>{{ $pj->produk->NamaProduk ?? '-' }}</td>
                    <td>{{ $pj->JumlahProduk }}</td>
                    <td>Rp {{ $pj->produk ? number_format($pj->produk->Harga, 0) : '-' }}</td>
                    <td>{{ $pj->Diskon }}%</td>

@php
    $harga = $pj->produk->Harga ?? 0;
    $jumlah = $pj->JumlahProduk ?? 0;
    $diskon = $pj->Diskon ?? 0;

    $subtotal = $harga * $jumlah;
    $total = $subtotal - ($subtotal * ($diskon / 100));
@endphp
<td>Rp {{ number_format($total, 0) }}</td>

                    <td>Rp {{ number_format($pj->NominalBayar ?? 0, 0) }}</td>
                    <td>
                    <a href="{{ route('penjualan.show', $pj->id) }}" class="btn btn-info btn-sm">
                         Detail Penjualan</a>


                    </td>
                </tr>


            @endforeach
        </tbody>
    </table>
</div>
@endsection
