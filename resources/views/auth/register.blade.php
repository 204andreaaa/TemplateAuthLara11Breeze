@extends('layouts.guest')
@section('title','Register')
@section('content')
<div class="card card-auth">
  <div class="card-body">
    <h5 class="mb-3">Daftar</h5>

    @if ($errors->any())
      <div class="alert alert-danger small">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register') }}">@csrf
      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input name="name" value="{{ old('name') }}" required class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" required class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" required class="form-control">
      </div>
      <button class="btn btn-primary w-100">Buat Akun</button>
    </form>

    <hr class="my-4">
    <div class="small text-center">
      Sudah punya akun? <a href="{{ route('login') }}">Login</a>
    </div>
  </div>
</div>
@endsection
