@extends('layouts.master')

@section('content')
<div class="content-wrapper p-4">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Tambah Produk</h4>

      <form action="{{ route('produk.store') }}" method="POST">
        @csrf
        <div class="mb-3">
          <label>Nama Produk</label>
          <input type="text" name="NamaProduk" value="{{ old('NamaProduk') }}" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Harga</label>
          <input type="number" step="0.01" name="Harga" value="{{ old('Harga') }}" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Stok</label>
          <input type="number" name="Stok" value="{{ old('Stok',0) }}" class="form-control" required>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
      </form>

    </div>
  </div>
</div>
@endsection
