@extends('layouts.master')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header text-center">
            <h4>DETAIL PENJUALAN</h4>
            <small>No: {{ $penjualan->id }}</small>
        </div>
        <div class="card-body">
            <p><strong>Tanggal:</strong> {{ $penjualan->TanggalPenjualan }}</p>
            <p><strong>Pelanggan:</strong> {{ $penjualan->pelanggan->NamaPelanggan }}</p>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $penjualan->produk->NamaProduk }}</td>
                        <td>{{ $penjualan->JumlahProduk }}</td>
                        <td>Rp {{ number_format($penjualan->produk->Harga, 0) }}</td>
                        <td>Rp {{ number_format($penjualan->JumlahProduk * $penjualan->produk->Harga, 0) }}</td>
                    </tr>
                </tbody>
            </table>

            <p><strong>Diskon:</strong> {{ $penjualan->Diskon }}%</p>
            <p><strong>Total Harga:</strong> Rp {{ number_format($penjualan->TotalHarga, 0) }}</p>
            <p><strong>Nominal Bayar:</strong> Rp {{ number_format($penjualan->NominalBayar, 0) }}</p>
            <p><strong>Kembalian:</strong> Rp {{ number_format($penjualan->NominalBayar - $penjualan->TotalHarga, 0) }}</p>

            <hr>
            <p class="text-center"><em>Terima kasih atas pembelian Anda!</em></p>
        </div>
        <div class="card-footer text-center">
            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            <a href="{{ route('penjualan.struk', $penjualan->id) }}" class="btn btn-primary btn-sm" target="_blank">
    Cetak Struk
</a>

        </div>
    </div>
</div>
@endsection
