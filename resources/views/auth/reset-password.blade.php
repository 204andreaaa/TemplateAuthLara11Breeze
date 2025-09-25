@extends('layouts.guest')
@section('title','Reset Password')
@section('content')
<div class="card card-auth">
  <div class="card-body">
    <h5 class="mb-3">Reset Password</h5>

    @if ($errors->any())
      <div class="alert alert-danger small">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">@csrf
      <input type="hidden" name="token" value="{{ request()->route('token') }}">
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ request('email') }}" required class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Password Baru</label>
        <input type="password" name="password" required class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Konfirmasi Password Baru</label>
        <input type="password" name="password_confirmation" required class="form-control">
      </div>
      <button class="btn btn-primary w-100">Ubah Password</button>
    </form>
  </div>
</div>
@endsection
