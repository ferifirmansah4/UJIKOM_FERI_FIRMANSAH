@extends('layouts.master')

@section('content')
<div class="content-wrapper p-4">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title mb-4">Tambah Penjualan</h4>

            <form action="{{ route('penjualan.store') }}" method="POST" id="penjualanForm">
                @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

                @csrf
                <div class="row g-3">

                    <!-- Pelanggan -->
                    <div class="col-md-6">
                        <label>Pelanggan</label>
                        <select name="id_pelanggan" id="id_pelanggan" class="form-control" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach($pelanggan as $p)
                                <option value="{{ $p->id }}">{{ $p->NamaPelanggan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Produk -->
                    <div class="col-md-6">
                        <label>Produk</label>
                        <select name="id_produk" id="id_produk" class="form-control" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($produk as $p)
                                <option value="{{ $p->id }}" data-harga="{{ $p->Harga }}" data-stok="{{ $p->Stok }}">
                                    {{ $p->NamaProduk }} - Rp {{ number_format($p->Harga,0)}} - {{ $p->Stok }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Jumlah & Diskon -->
                    <div class="col-md-3">
                        <label>Jumlah</label>
                        <input type="number" id="JumlahProduk" name="JumlahProduk" class="form-control" min="1" value="1" required>
                    </div>
                    <div class="col-md-3">
                        <label>Diskon (%)</label>
                        <input type="number" id="Diskon" name="Diskon" class="form-control" min="0" max="100" value="0" required>
                    </div>

                    <!-- Subtotal & Total -->
                    <div class="col-md-3">
                        <label>Subtotal</label>
                        <input type="text" id="Subtotal" class="form-control" readonly>
                    </div>
                    <div class="col-md-3">
                        <label>Total Harga</label>
                        <input type="text" id="TotalHarga" name="TotalHarga" class="form-control" readonly>
                    </div>

                    <!-- Bayar & Kembali -->
                    <div class="col-md-6">
                        <label>Bayar</label>
                        <input type="text" id="NominalBayar" name="NominalBayar" class="form-control" min="0" required>
                    </div>
                    <div class="col-md-6">
                        <label>Uang Kembali</label>
                        <input type="text" id="UangKembali" class="form-control" readonly>
                    </div>

                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
const produkSelect = document.getElementById('id_produk');
const jumlahInput = document.getElementById('JumlahProduk');
const diskonInput = document.getElementById('Diskon');
const subtotalInput = document.getElementById('Subtotal');
const totalInput = document.getElementById('TotalHarga');
const bayarInput = document.getElementById('NominalBayar');
const kembaliInput = document.getElementById('UangKembali');

function hitungSubtotal() {
    const harga = parseFloat(produkSelect.selectedOptions[0]?.dataset.harga || 0);
    const jumlah = parseInt(jumlahInput.value) || 0;
    const diskon = parseFloat(diskonInput.value) || 0;

    const subtotal = harga * jumlah;
    const total = subtotal - (subtotal * (diskon / 100));

    subtotalInput.value = subtotal.toLocaleString('id-ID');
    totalInput.value = total.toLocaleString('id-ID');

    hitungKembali();
}

function hitungKembali() {
    // hapus titik ribuan
    const total = parseFloat(totalInput.value.replace(/\./g, '').replace(/,/g, '')) || 0;
    const bayar = parseFloat(bayarInput.value.replace(/\./g, '').replace(/,/g, '')) || 0;
    const kembali = bayar - total;
    kembaliInput.value = kembali.toLocaleString('id-ID'); // format Indonesia
}


produkSelect.addEventListener('change', hitungSubtotal);
jumlahInput.addEventListener('input', hitungSubtotal);
diskonInput.addEventListener('input', hitungSubtotal);
bayarInput.addEventListener('input', hitungKembali);
</script>

@endsection
