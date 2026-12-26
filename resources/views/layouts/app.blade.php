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
      <span class="logo">{{ config('organisasi.inisial') }}</span>
      <span>{{ config('organisasi.nama') }}<small>{{ config('organisasi.cabang_singkat') }}</small></span>
    </a>
    <nav class="menu" id="menu" aria-label="Menu utama">
      @foreach ($menu as $rute => $label)
        @php($aktif = request()->routeIs($rute, $rute . '.*'))
        <a href="{{ route($rute) }}" @class(['active' => $aktif]) @if($aktif) aria-current="page" @endif>{{ $label }}</a>
      @endforeach
      @auth
        {{-- Di layar HP tombol akun pindah ke sini supaya header tidak melebar. --}}
        <a class="menu-hp" href="{{ route('admin.dashboard') }}">Panel admin</a>
        <form class="menu-hp" method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit">Keluar</button>
        </form>
      @endauth
    </nav>
    <div class="nav-right">
      @auth
        <a class="btn btn-outline btn-sm akun-btn" href="{{ route('admin.dashboard') }}">Admin</a>
        <form class="akun-btn" method="POST" action="{{ route('logout') }}">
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
      <div class="foot-brand">
        <a class="brand" href="{{ route('beranda') }}"><span class="logo">{{ config('organisasi.inisial') }}</span><span>{{ config('organisasi.nama') }}</span></a>
        <p>{{ config('organisasi.deskripsi') }}</p>
        <div class="socials">
          @foreach (config('organisasi.sosial') as [$kunci, $nama, $url])
            <a class="so-{{ $kunci }}" href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $nama }} {{ config('organisasi.nama') }}" title="{{ $nama }}">@include('partials.ikon-sosial', ['ikon' => $kunci])</a>
          @endforeach
        </div>
      </div>
      <nav aria-label="Tautan cepat">
        <h4>Tautan Cepat</h4>
        <ul class="foot-links">
          <li><a href="{{ route('blog') }}">Blog</a></li>
          <li><a href="{{ route('agenda') }}">Agenda</a></li>
          <li><a href="{{ route('galeri') }}">Galeri</a></li>
          <li><a href="{{ route('pengurus') }}">Pengurus</a></li>
          <li><a href="{{ route('kader') }}">Kader</a></li>
          <li><a href="{{ route('perpus') }}">Perpustakaan</a></li>
        </ul>
      </nav>
      <div>
        <h4>Sekretariat</h4>
        <ul>
          <li><a href="{{ config('organisasi.kontak.peta') }}" target="_blank" rel="noopener">{{ config('organisasi.kontak.alamat') }}</a></li>
          <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', config('organisasi.kontak.telepon')) }}">{{ config('organisasi.kontak.telepon') }}</a></li>
          <li><a href="mailto:{{ config('organisasi.kontak.email') }}">{{ config('organisasi.kontak.email') }}</a></li>
        </ul>
      </div>
    </div>
    <div class="copy">
      <span>© {{ now()->year }} {{ config('organisasi.cabang') }}</span>
      <span>@guest<a href="{{ route('login') }}">Masuk admin</a> · @endguest Foto latar beranda: Unsplash</span>
    </div>
  </div>
</footer>

<div class="modal" id="modal" role="dialog" aria-modal="true" aria-label="Pratinjau foto"></div>
<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
</body>
</html>
