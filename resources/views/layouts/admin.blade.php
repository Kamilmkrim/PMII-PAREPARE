<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>{{ $title ?? 'Dasbor' }} · Admin {{ config('organisasi.nama') }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body class="admin" @if(session('toast')) data-flash="{{ session('toast') }}" @endif>

<header class="header">
  <div class="container nav">
    <a class="brand" href="{{ route('admin.dashboard') }}">
      <span class="logo">O</span>
      <span>Panel Admin<small>{{ config('organisasi.nama') }}</small></span>
    </a>
    <div class="nav-right">
      <a class="btn btn-outline btn-sm" href="{{ route('beranda') }}">Lihat situs</a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-yellow btn-sm" type="submit">Keluar</button>
      </form>
    </div>
  </div>
</header>

<div class="container admin-wrap">
  <nav class="admin-side" aria-label="Menu admin">
    <a href="{{ route('admin.dashboard') }}" @class(['on' => request()->routeIs('admin.dashboard')])>Dasbor</a>
    @foreach (\App\Admin\Resources::all() as $key => $res)
      <a href="{{ route('admin.index', $key) }}" @class(['on' => request()->route('resource') === $key])>{{ $res['label'] }}</a>
    @endforeach
  </nav>
  <main class="admin-main">
    @yield('content')
  </main>
</div>

<div class="modal" id="modal" role="dialog" aria-modal="true" aria-label="Pratinjau"></div>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
</body>
</html>
