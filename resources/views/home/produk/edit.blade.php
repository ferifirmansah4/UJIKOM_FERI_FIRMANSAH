@extends('layouts.master')

@section('content')
<div class="content-wrapper p-4">

  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Edit produk</h4>

      <form action="{{ route('produk.update', $produk->id) }}" method="POST">
    @csrf
    @method('PUT')



        <div class="mb-3">
          <label>Nama produk</label>
          <input type="text" name="NamaProduk" class="form-control" value="{{ $produk->NamaProduk }}" required>
        </div>

        <div class="mb-3">
          <label>harga</label>
          <input type="number" name="Harga" class="form-control" value="{{ $produk->Harga }}">
        </div>

        <div class="mb-3">
          <label>stok</label>
          <input type="number" name="Stok" class="form-control" value="{{ $produk->Stok }}">
        </div>

        <button class="btn btn-warning">Update</button>
        <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
      </form>

    </div>
  </div>

</div>
@endsection
