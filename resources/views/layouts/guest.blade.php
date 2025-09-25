<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', config('app.name'))</title>

  {{-- Bootstrap (tanpa npm) --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  {{-- Bootstrap Icons + Font --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --ink:#121826;
      --muted:#6b7280;
      --glass: rgba(255,255,255,.75);
      --brand:#7c3aed;   /* purple */
      --brand2:#06b6d4;  /* cyan  */
      --brand-dark:#4c1d95;
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0; font-family:"Poppins",system-ui,-apple-system,Segoe UI,Roboto,"Helvetica Neue",Arial;
      color:var(--ink); background: #0f172a;
    }

    /* Split layout */
    .auth-grid{min-height:100%; display:grid; grid-template-columns: 1.1fr 0.9fr;}
    @media (max-width: 992px){ .auth-grid{grid-template-columns: 1fr} .hero{display:none} }

    /* Left hero */
    .hero{
      position:relative; overflow:hidden; padding:56px; color:#fff;
      background:
        radial-gradient(1200px 800px at -10% -20%, rgba(124,58,237,.22), transparent 60%),
        radial-gradient(900px 600px at 110% 10%, rgba(6,182,212,.22), transparent 60%),
        linear-gradient(135deg, #111827 0%, #0b1224 70%);
    }
    .hero .title{font-weight:700; line-height:1.15; letter-spacing:.2px}
    .hero .subtitle{color:#c7d2fe}

    /* Animated blobs */
    .blob, .blob2{
      position:absolute; border-radius:50%;
      filter: blur(40px); opacity:.55; mix-blend-mode: screen;
      animation: float 18s ease-in-out infinite;
    }
    .blob{ width:380px; height:380px; left:-60px; top:120px; background: radial-gradient(circle at 30% 30%, rgba(124,58,237,.9), rgba(124,58,237,.2)); }
    .blob2{ width:420px; height:420px; right:-80px; bottom:-60px; background: radial-gradient(circle at 30% 30%, rgba(6,182,212,.9), rgba(6,182,212,.2)); animation-delay: -6s;}
    @keyframes float{ 0%,100%{transform:translateY(0)} 50%{transform:translateY(-24px)} }

    .hero-card{
      display:inline-block; margin-top:28px; padding:14px 18px; border-radius:16px;
      background: linear-gradient(90deg, rgba(124,58,237,.25), rgba(6,182,212,.25));
      border:1px solid rgba(255,255,255,.12); backdrop-filter: blur(6px);
      font-weight:600
    }

    /* Right form glass card */
    .panel{
      display:flex; align-items:center; justify-content:center; padding:32px;
      background:
        radial-gradient(900px 500px at 10% -10%, rgba(124,58,237,.06), transparent 60%),
        radial-gradient(1000px 600px at 120% 10%, rgba(6,182,212,.06), transparent 60%),
        linear-gradient(180deg, #f7fafc 0%, #f8fafb 100%);
    }
    .card-auth{
      width:100%; max-width:460px; border-radius:22px; overflow:hidden;
      border:1px solid rgba(255,255,255,.8); background: var(--glass);
      box-shadow: 0 25px 80px rgba(17,24,39,.15);
      backdrop-filter: saturate(160%) blur(12px);
    }
    .brand-badge{
      display:inline-flex; align-items:center; gap:10px; font-weight:600;
      background: linear-gradient(90deg, var(--brand), var(--brand2));
      color:#fff; padding:10px 14px; border-radius:999px; box-shadow: 0 10px 34px rgba(124,58,237,.35);
    }
    .muted{color:var(--muted)}
    .input-group.fancy .input-group-text {
    background:#fff;
    border-right:0;
    border-radius:12px 0 0 12px;
    }
    .input-group.fancy .form-control {
    border-left:0;
    border-radius:0 12px 12px 0;
    }
    .input-group.fancy .form-control:focus {
    box-shadow: 0 0 0 .2rem rgba(124,58,237,.15);
    border-color:#c4b5fd;
    }
    .input-group .btn-eye {
    border-left:0;
    border-radius:0 12px 12px 0;
    }
    .btn-brand{
      background:linear-gradient(90deg, var(--brand), var(--brand2)); border:none; color:#fff; font-weight:600;
      box-shadow: 0 12px 28px rgba(124,58,237,.28);
    }
    .btn-brand:hover{ filter:brightness(.95) }
    .help a{ text-decoration:none }
    .help a:hover{ text-decoration:underline }
    .divider{display:flex; align-items:center; gap:12px; color:#9aa3af; font-size:.9rem}
    .divider::before,.divider::after{content:""; flex:1; height:1px; background:#e5e7eb}
    .xsmall{font-size:.88rem}
    .logo-mini{
      width:38px; height:38px; border-radius:10px;
      background: radial-gradient(circle at 30% 30%, #fff, #e0e7ff 60%);
      display:grid; place-items:center; color:var(--brand-dark);
      box-shadow: inset 0 0 0 1px rgba(124,58,237,.25);
    }

    /* Dark scheme tweak */
    @media (prefers-color-scheme: dark){
      .panel{ background: linear-gradient(180deg, #0b1224 0%, #0e152b 100%) }
      .card-auth{ background: rgba(17,24,39,.7); border-color: rgba(255,255,255,.06) }
      .muted{ color:#9aa3af }
      body{ color:#e5e7eb }
    }
    /* Hilangin tombol eye bawaan browser */
    input[type="password"]::-ms-reveal,
    input[type="password"]::-ms-clear {
    display: none !important;
    }
    input[type="password"]::-webkit-credentials-auto-fill-button,
    input[type="password"]::-webkit-clear-button {
    display: none !important;
    }
  </style>
</head>
<body>
  <div class="auth-grid">
    {{-- LEFT HERO --}}
    <section class="hero">
      <div class="blob"></div><div class="blob2"></div>

      <div class="d-flex align-items-center gap-3">
        <div class="logo-mini">
          <i class="bi bi-stars"></i>
        </div>
        <div>
          <div class="fw-bold" style="letter-spacing:.2px">{{ config('app.name','Laravel') }}</div>
          <div class="xsmall" style="color:#a5b4fc">Sign in portal</div>
        </div>
      </div>

      <h1 class="title display-5 mt-4 mb-2">Masuk & Kelola <br>semuanya lebih cepat</h1>
      <p class="subtitle mb-4">UI ringan, aman, dan responsif. Tanpa NPM, full CDN.</p>

      <div class="hero-card">
        <i class="bi bi-shield-lock me-2"></i> Enkripsi & proteksi CSRF aktif
      </div>
    </section>

    {{-- RIGHT FORM PANEL --}}
    <section class="panel">
      @yield('content')
    </section>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
