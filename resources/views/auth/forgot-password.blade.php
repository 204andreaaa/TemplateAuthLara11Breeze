@extends('layouts.guest')
@section('title','Lupa Password')
@section('content')
<div class="card card-auth">
  <div class="card-body">
    <h5 class="mb-3">Lupa Password</h5>

    @if (session('status'))
      <div class="alert alert-success small">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
      <div class="alert alert-danger small">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">@csrf
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required class="form-control">
      </div>
      <button class="btn btn-primary w-100">Kirim Link Reset</button>
    </form>
  </div>
</div>
@endsection
