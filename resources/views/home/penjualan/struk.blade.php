@extends('layouts.auth')

@section('content')
<div class="container" style="max-width: 500px; margin: auto;">
    <div class="card">
        <div class="card-body text-center">
            <h4>STRUK PENJUALAN</h4>
            <small>No: {{ $penjualan->id }}</small>
            <hr>

            <p><strong>Tanggal:</strong> {{ $penjualan->TanggalPenjualan }}</p>
            <p><strong>Pelanggan:</strong> {{ $penjualan->pelanggan->NamaPelanggan }}</p>

            <table class="table table-bordered table-sm mt-3">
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
            <p><strong>Bayar:</strong> Rp {{ number_format($penjualan->NominalBayar, 0) }}</p>
            <p><strong>Kembalian:</strong> Rp {{ number_format($penjualan->NominalBayar - $penjualan->TotalHarga, 0) }}</p>

            <hr>
            <p><em>Terima kasih atas pembelian Anda!</em></p>

            <button class="btn btn-primary mt-3" onclick="window.print()">Cetak Struk</button>
            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary mt-3">Kembali</a>
        </div>
    </div>
</div>
@endsection
