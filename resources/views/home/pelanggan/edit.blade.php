@extends('layouts.master')

@section('content')
<div class="content-wrapper p-4">

  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Edit Pelanggan</h4>

      <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
    @csrf
    @method('PUT')



        <div class="mb-3">
          <label>Nama Pelanggan</label>
          <input type="text" name="NamaPelanggan" class="form-control" value="{{ $pelanggan->NamaPelanggan }}" required>
        </div>

        <div class="mb-3">
          <label>Alamat</label>
          <textarea name="Alamat" class="form-control" rows="3">{{ $pelanggan->Alamat }}</textarea>
        </div>

        <div class="mb-3">
          <label>No Telepon</label>
          <input type="number" name="NomorTelepon" class="form-control" value="{{ $pelanggan->NomorTelepon }}">
        </div>

        <button class="btn btn-warning">Update</button>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Batal</a>
      </form>

    </div>
  </div>

</div>
@endsection
