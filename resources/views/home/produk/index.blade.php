@extends('layouts.master')

@section('content')
<div class="content-wrapper p-4">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Daftar Produk</h4>

      <div class="d-flex justify-content-end mb-2">
        <a href="{{ route('produk.create') }}" class="btn btn-primary">+ Tambah Produk</a>
      </div>

      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>#</th>
              <th>Nama</th>
              <th>Harga</th>
              <th>Stok</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($produk as $p)
            <tr>
              <td>{{ $loop->iteration + ($produk->currentPage()-1)*$produk->perPage() }}</td>
              <td>{{ $p->NamaProduk }}</td>
              <td>Rp {{ number_format($p->Harga,0,',','.') }}</td>
              <td>{{ $p->Stok  }}</td>
              <td>

                
                <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('produk.destroy', $p->id) }}" method="POST" style="display:inline-block">
             @csrf
              @method('DELETE')
                   <button class="btn btn-sm btn-danger" onclick="return confirm('yakin hapus produk?')">Hapus</button>
                </form>

              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      {{ $produk->links() }}
    </div>
  </div>
</div>
@endsection
