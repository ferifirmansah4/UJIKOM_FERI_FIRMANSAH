@extends('layouts.master')

@section('content')
<div class="content-wrapper p-4">

  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Edit user</h4>

      <form action="{{ route('user.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')



        <div class="mb-3">
          <label>Nama user</label>
          <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
        </div>

        <div class="mb-3">
          <label>email</label>
          <input type="email" name="email" class="form-control" value="{{ $user->email }}">
        </div>

        <div class="mb-3">
          <label>password</label>
          <input type="password" name="password" class="form-control" value="{{ $user->password }}">
        </div>

        <div class="mb-3">
          <label>password confirmation</label>
          <input type="password" name="password_confirmation" class="form-control" value="{{ $user->password_confirmation }}">
        </div>

        <button class="btn btn-warning">Update</button>
        <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
      </form>

    </div>
  </div>

</div>
@endsection
