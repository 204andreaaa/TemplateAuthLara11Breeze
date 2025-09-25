@extends('layouts.guest')
@section('title','Verifikasi Email')
@section('content')
<div class="card card-auth">
  <div class="card-body">
    <h5 class="mb-3">Verifikasi Email</h5>
    <p class="small text-muted">Kami sudah kirim link verifikasi ke email kamu.</p>
    @if (session('status') == 'verification-link-sent')
      <div class="alert alert-success small">Link verifikasi baru telah dikirim.</div>
    @endif
    <form method="POST" action="{{ route('verification.send') }}" class="mb-2">@csrf
      <button class="btn btn-primary w-100">Kirim Ulang Email Verifikasi</button>
    </form>
    <form method="POST" action="{{ route('logout') }}">@csrf
      <button class="btn btn-outline-secondary w-100">Logout</button>
    </form>
  </div>
</div>
@endsection
