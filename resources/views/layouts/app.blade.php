<!DOCTYPE html>
<html lang="id" class="no-js">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<script>document.documentElement.classList.replace('no-js', 'js')</script>
<title>{{ $title ?? 'Beranda' }} · {{ config('organisasi.nama') }}</title>
@include('partials.meta-og')
<link rel="preload" href="{{ asset('fonts/inter-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('fonts/cinzel-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
@include('partials.ikon-situs')
</head>
<body @if(session('toast')) data-flash="{{ session('toast') }}" @endif>

@php
  $menu = [
    'beranda' => 'Beranda',
    'pengurus' => 'Struktur Pengurus',
    'galeri' => 'Galeri',
    'agenda' => 'Agenda',
    'blog' => 'Blog',
    'perpus' => 'Perpustakaan',
    'kader' => 'Kader',
  ];
@endphp

<header class="header">
  <div class="container nav">
    <a class="brand" href="{{ route('beranda') }}">
      @include('partials.logo')
      <span>{{ config('organisasi.nama') }}<small>{{ config('organisasi.cabang_singkat') }}</small></span>
    </a>
    <nav class="menu" id="menu" aria-label="Menu utama">
      @foreach ($menu as $rute => $label)
        @php
          $aktif = request()->routeIs($rute, $rute . '.*');
        @endphp
        <a href="{{ route($rute) }}" @class(['active' => $aktif]) @if($aktif) aria-current="page" @endif>{{ $label }}</a>
      @endforeach
      @auth
        {{-- Di layar HP tombol akun pindah ke sini supaya header tidak melebar. --}}
        @if (auth()->user()->isKader())
          <a class="menu-hp" href="{{ route('kader') }}#data-saya">Data saya</a>
        @else
          <a class="menu-hp" href="{{ route('admin.dashboard') }}">Panel admin</a>
        @endif
        <form class="menu-hp" method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit">Keluar</button>
        </form>
      @endauth
    </nav>
    <div class="nav-right">
      @auth
        @if (auth()->user()->isKader())
          <a class="btn btn-outline btn-sm akun-btn" href="{{ route('kader') }}#data-saya">Data saya</a>
        @else
          <a class="btn btn-outline btn-sm akun-btn" href="{{ route('admin.dashboard') }}">Admin</a>
        @endif
        <form class="akun-btn" method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="btn btn-yellow btn-sm" type="submit">Keluar</button>
        </form>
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
        <a class="brand" href="{{ route('beranda') }}">@include('partials.logo')<span>{{ config('organisasi.nama') }}</span></a>
        <p>{{ config('organisasi.deskripsi') }}</p>
        <div class="socials">
          @foreach (collect(config('organisasi.sosial'))->filter(fn ($s) => filled($s[2])) as [$kunci, $nama, $url])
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
          <li><a href="{{ route('isi-kader') }}">Isi Data Kader</a></li>
        </ul>
      </nav>
      <div>
        <h4>Sekretariat</h4>
        <ul class="kontak">
          <li><a href="{{ config('organisasi.kontak.peta') }}" target="_blank" rel="noopener"><svg class="kontak-ikon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" d="M12 21s-7-6.1-7-11.5a7 7 0 0 1 14 0C19 14.9 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg><span>{{ config('organisasi.kontak.alamat') }}</span></a></li>
          @php
            // Nomor WhatsApp internasional: buang selain angka, 0 di depan jadi 62.
            $wa = preg_replace('/^0/', '62', preg_replace('/\D/', '', (string) config('organisasi.kontak.telepon')));
          @endphp
          @if ($wa)
            <li><a href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Halo ' . config('organisasi.nama') . ', ') }}" target="_blank" rel="noopener" aria-label="Kirim pesan WhatsApp ke {{ config('organisasi.kontak.telepon') }}"><span class="kontak-ikon">@include('partials.ikon-sosial', ['ikon' => 'whatsapp'])</span><span>{{ config('organisasi.kontak.telepon') }}</span></a></li>
          @endif
          @if (config('organisasi.kontak.email'))
            <li><a href="mailto:{{ config('organisasi.kontak.email') }}?subject={{ rawurlencode('Pesan dari website ' . config('organisasi.nama')) }}" aria-label="Kirim email ke {{ config('organisasi.kontak.email') }}"><svg class="kontak-ikon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg><span>{{ config('organisasi.kontak.email') }}</span></a></li>
          @endif
          @guest
            <li><a href="{{ route('login') }}"><svg class="kontak-ikon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M14 4h4a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-4M10 8l4 4-4 4M14 12H3" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Log in</span></a></li>
          @endguest
        </ul>
      </div>
    </div>
    <div class="copy">
      <span>© {{ now()->year }} {{ config('organisasi.cabang') }}</span>
    </div>
  </div>
</footer>

<div class="modal" id="modal" role="dialog" aria-modal="true" aria-label="Pratinjau foto"></div>
<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
</body>
</html>
