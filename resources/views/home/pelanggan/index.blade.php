@extends('layouts.master')

@section('content')
<div class="content-wrapper p-4">

  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Daftar Pelanggan</h4>

      <a href="{{ route('pelanggan.create') }}" class="btn mb-2 btn-primary float-end">+ Tambah Pelanggan</a>
      <div class="clearfix mb-3"></div>

      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>#</th>
              <th>Nama</th>
              <th>Alamat</th>
              <th>No Telp</th>
              <th>Aksi</th>
            </tr>
          </thead>

          <tbody>
            @foreach($pelanggan as $p)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $p->NamaPelanggan }}</td>
              <td>{{ $p->Alamat }}</td>
              <td>{{ $p->NomorTelepon }}</td>
              <td>
                <a href="{{ route('pelanggan.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('pelanggan.destroy', $p->id) }}"
                      method="POST" style="display:inline-block">
                  @csrf
                  @method('DELETE')
                  <button onclick="return confirm('Hapus pelanggan?')" class="btn btn-sm btn-danger">
                    Hapus
                  </button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>

        </table>
      </div>

    </div>
  </div>

</div>
@endsection
