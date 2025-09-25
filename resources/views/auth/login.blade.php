@extends('layouts.guest')
@section('title','Masuk')

@section('content')
<div class="card-auth">
  <div class="p-4 p-md-5">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
      <span class="brand-badge">
        <i class="bi bi-lightning-charge-fill"></i>
        {{ config('app.name','Laravel') }}
      </span>
      <a href="{{ url('/') }}" class="xsmall muted text-decoration-none">
        <i class="bi bi-arrow-left-short"></i> Kembali
      </a>
    </div>

    <div class="mb-3">
      <h2 class="h4 mb-1">Selamat datang kembali 👋</h2>
      <p class="muted mb-0">Masuk untuk melanjutkan ke dashboard.</p>
    </div>

    {{-- Alerts --}}
    @if(session('status'))
      <div class="alert alert-success py-2 xsmall mb-3">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
      <div class="alert alert-danger py-2 xsmall mb-3">{{ $errors->first() }}</div>
    @endif

    {{-- Form --}}
    <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
      @csrf

      {{-- EMAIL --}}
        <div class="mb-3">
        <label class="form-label xsmall mb-1">Email</label>
        <div class="input-group input-group-lg fancy">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus class="form-control" placeholder="you@mail.com">
        </div>
        </div>

        {{-- PASSWORD --}}
        <div class="mb-3">
        <label class="form-label xsmall mb-1">Password</label>
        <div class="input-group input-group-lg fancy">
            <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
            <input type="password" id="password" name="password" required class="form-control" placeholder="••••••••">
            <button class="btn btn-outline-secondary btn-eye" type="button" id="togglePwd" aria-label="Tampilkan/Sembunyikan">
            <i class="bi bi-eye"></i>
            </button>
        </div>
        </div>


      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="remember" id="remember">
          <label class="form-check-label xsmall" for="remember">Ingat saya</label>
        </div>
        <a class="xsmall text-decoration-none" href="{{ route('password.request') }}">Lupa password?</a>
      </div>

      <button class="btn btn-brand w-100 py-2" id="btnSubmit">
        <span class="me-1">Masuk</span>
        <span class="spinner-border spinner-border-sm d-none" id="btnSpinner" role="status" aria-hidden="true"></span>
      </button>
    </form>

    <div class="divider my-4">atau</div>

    {{-- Social placeholders (nonaktif, siap dihubungkan Socialite) --}}
    <div class="d-grid gap-2">
      <button class="btn btn-light border" type="button" disabled>
        <img src="https://www.svgrepo.com/show/475656/google-color.svg" width="16" class="me-2">
        Masuk dengan Google (segera)
      </button>
    </div>

    <div class="text-center mt-4">
      <span class="muted xsmall">Belum punya akun?</span>
      <a href="{{ route('register') }}" class="xsmall ms-1 text-decoration-none">Daftar sekarang</a>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  // Toggle show/hide password
  document.getElementById('togglePwd').addEventListener('click', function () {
    const input = document.getElementById('password');
    const icon = this.querySelector('i');
    input.type = input.type === 'password' ? 'text' : 'password';
    icon.classList.toggle('bi-eye');
    icon.classList.toggle('bi-eye-slash');
  });

  // Spinner & HTML5 validation
  document.getElementById('loginForm').addEventListener('submit', function(e){
    if(!this.checkValidity()){
      e.preventDefault(); e.stopPropagation(); this.classList.add('was-validated'); return;
    }
    const btn = document.getElementById('btnSubmit');
    const spn = document.getElementById('btnSpinner');
    btn.setAttribute('disabled','disabled'); spn.classList.remove('d-none');
  }, false);
</script>
@endpush
