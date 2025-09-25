<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', config('app.name'))</title>

  {{-- Bootstrap via CDN (tanpa npm) --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>body{background:#f6f7fb}</style>
</head>
<body>
  <nav class="navbar navbar-light bg-white border-bottom mb-3">
    <div class="container">
      <a class="navbar-brand fw-bold" href="{{ url('/') }}">{{ config('app.name','Laravel') }}</a>
      @auth
      <form action="{{ route('logout') }}" method="POST" class="ms-auto">
        @csrf
        <button class="btn btn-sm btn-outline-secondary">Logout</button>
      </form>
      @endauth
    </div>
  </nav>

  <main class="container py-4">
    @yield('content')
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
