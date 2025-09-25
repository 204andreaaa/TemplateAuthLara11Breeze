@extends('layouts.guest')
@section('content')
<div class="card card-auth"><div class="card-body">
  <a href="{{ route('login') }}" class="btn btn-primary w-100 mb-2">Login</a>
  <a href="{{ route('register') }}" class="btn btn-outline-primary w-100">Register</a>
</div></div>
@endsection
