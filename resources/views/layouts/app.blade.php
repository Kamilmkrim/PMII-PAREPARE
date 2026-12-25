<!DOCTYPE html>
<html lang="id" class="no-js">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<script>document.documentElement.classList.replace('no-js', 'js')</script>
<title>{{ $title ?? 'Beranda' }} · {{ config('organisasi.nama') }}</title>
<meta name="description" content="Website {{ config('organisasi.nama') }}: profil, struktur pengurus, galeri, agenda, blog, data kader, dan perpustakaan.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body @if(session('toast')) data-flash="{{ session('toast') }}" @endif>

@php
  $menu = [
    'beranda' => 'Beranda',
    'pengurus' => 'Struktur Pengurus',
    'galeri' => 'Galeri',
    'agenda' => 'Agenda',
    'blog' => 'Blog',
    'kader' => 'Kader',
    'perpus' => 'Perpustakaan',
  ];
@endphp

<header class="header">
  <div class="container nav">
    <a class="brand" href="{{ route('beranda') }}">
      <span class="logo">O</span>
      <span>{{ config('organisasi.nama') }}<small>{{ config('organisasi.cabang') }}</small></span>
    </a>
    <nav class="menu" id="menu" aria-label="Menu utama">
      @foreach ($menu as $rute => $label)
        @php($aktif = request()->routeIs($rute, $rute . '.*'))
        <a href="{{ route($rute) }}" @class(['active' => $aktif]) @if($aktif) aria-current="page" @endif>{{ $label }}</a>
      @endforeach
    </nav>
    <div class="nav-right">
      @auth
        <a class="btn btn-outline btn-sm" href="{{ route('admin.dashboard') }}">Admin</a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="btn btn-yellow btn-sm" type="submit">Keluar</button>
        </form>
      @else
        <a class="btn btn-yellow btn-sm" href="{{ route('login') }}">Login</a>
      @endauth
      <button class="burger" id="burger" aria-label="Buka menu" aria-expanded="false" aria-controls="menu">
        <svg width="20" height="14" viewBox="0 0 20 14" aria-hidden="true"><path d="M0 1h20M0 7h20M0 13h20" stroke="#fff" stroke-width="2"/></svg>
      </button>
    </div>
  </div>
</header>

<main id="app">
  @yield('content')
</main>

<footer class="footer">
  <div class="container">
    <div class="foot-grid">
      <div>
        <a class="brand" href="{{ route('beranda') }}"><span class="logo">O</span><span>{{ config('organisasi.nama') }}</span></a>
        <p>{{ config('organisasi.deskripsi') }}</p>
        <div class="socials">
          <button type="button" data-toast="Tautan Facebook belum diatur" aria-label="Facebook">Fb</button>
          <button type="button" data-toast="Tautan Instagram belum diatur" aria-label="Instagram">Ig</button>
          <button type="button" data-toast="Tautan YouTube belum diatur" aria-label="YouTube">Yt</button>
        </div>
      </div>
      <div>
        <h4>Tautan Cepat</h4>
        <ul>
          <li><a href="{{ route('galeri') }}">Galeri</a></li>
          <li><a href="{{ route('agenda') }}">Agenda</a></li>
          <li><a href="{{ route('blog') }}">Blog</a></li>
          <li><a href="{{ route('kader') }}">Kader</a></li>
          <li><a href="{{ route('perpus') }}">Perpustakaan</a></li>
        </ul>
      </div>
      <div>
        <h4>Kontak</h4>
        <ul>
          <li>{{ config('organisasi.kontak.alamat') }}</li>
          <li>{{ config('organisasi.kontak.telepon') }}</li>
          <li>{{ config('organisasi.kontak.email') }}</li>
        </ul>
      </div>
      <div>
        <h4>Akun</h4>
        <ul>
          @guest<li><a href="{{ route('login') }}">Masuk</a></li>@endguest
          @auth<li>{{ auth()->user()->name }}</li>@endauth
          <li><a href="{{ route('pengurus') }}">Struktur Pengurus</a></li>
        </ul>
      </div>
    </div>
    <div class="copy">
      <span>© {{ now()->year }} {{ config('organisasi.nama') }}. Semua hak dilindungi.</span>
      <span>Tampilan contoh · semua foto adalah ilustrasi</span>
    </div>
  </div>
</footer>

<div class="modal" id="modal" role="dialog" aria-modal="true" aria-label="Pratinjau foto"></div>
<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
</body>
</html>
