<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>{{ $title ?? 'Dasbor' }} · Admin {{ config('organisasi.nama') }}</title>
<link rel="preload" href="{{ asset('fonts/inter-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('fonts/cinzel-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ asset('vendor/sweetalert2/sweetalert2.min.css') }}?v=11.26.35">
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
@include('partials.ikon-situs')
</head>
<body class="admin" @if(session('toast')) data-flash="{{ session('toast') }}" data-flash-jenis="{{ session('toast_jenis', 'success') }}" @endif>
@php
  $saya = auth()->user();
  // Menu sesuai peran: super admin semua menu; akun komisariat/rayon hanya Kader Aktif dan Galeri.
  $menu = \App\Admin\Akses::menu($saya);
  $aktif = request()->route('resource');
@endphp

<div class="adm">
  <header class="adm-top">
    <button class="adm-burger" type="button" id="adm-burger" aria-expanded="false" aria-controls="adm-side" aria-label="Buka menu admin">
      <span aria-hidden="true"></span>
    </button>
    <a class="adm-brand" href="{{ route('admin.dashboard') }}">
      @include('partials.logo')
      <span>Panel Admin<small>{{ config('organisasi.nama') }}</small></span>
    </a>
  </header>

  <aside class="adm-side" id="adm-side">
    <a class="adm-brand" href="{{ route('admin.dashboard') }}">
      @include('partials.logo')
      <span>Panel Admin<small>{{ config('organisasi.nama') }}</small></span>
    </a>

    <nav class="adm-nav" aria-label="Menu admin">
      <a href="{{ route('admin.dashboard') }}" @class(['on' => request()->routeIs('admin.dashboard')]) @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>Dasbor</a>
      @foreach ($menu as $judul => $isi)
        <p class="adm-nav-title">{{ $judul }}</p>
        @foreach ($isi as $key => $m)
          <a href="{{ route('admin.index', $key) }}" @class(['on' => $aktif === $key]) @if($aktif === $key) aria-current="page" @endif>
            {{ $m['label'] }}
            <span class="adm-angka">
              @if ($m['antre'])<span class="adm-antre" title="{{ $m['antre'] }} menunggu verifikasi"><span class="sr-only">, </span>{{ $m['antre'] }} baru</span>@endif
              <span class="adm-count">{{ $m['jumlah'] }}</span>
            </span>
          </a>
        @endforeach
      @endforeach
      <p class="adm-nav-title">Pengaturan</p>
      @if ($saya->isSuper())
        <a href="{{ route('admin.akun-wilayah') }}" @class(['on' => request()->routeIs('admin.akun-wilayah')]) @if(request()->routeIs('admin.akun-wilayah')) aria-current="page" @endif>Akun komisariat &amp; rayon</a>
        <a href="{{ route('admin.teks') }}" @class(['on' => request()->routeIs('admin.teks')]) @if(request()->routeIs('admin.teks')) aria-current="page" @endif>Teks &amp; gambar situs</a>
        <a href="{{ route('admin.pilihan') }}" @class(['on' => request()->routeIs('admin.pilihan')]) @if(request()->routeIs('admin.pilihan')) aria-current="page" @endif>Kategori &amp; pilihan</a>
      @endif
      <a href="{{ route('admin.akun') }}" @class(['on' => request()->routeIs('admin.akun')]) @if(request()->routeIs('admin.akun')) aria-current="page" @endif>Akun saya</a>
    </nav>

    <div class="adm-user">
      <p><b>{{ $saya->name }}</b><small>{{ $saya->labelPeran() }}</small><small>{{ $saya->email }}</small></p>
      <div class="adm-user-btns">
        <a class="btn btn-outline btn-sm" href="{{ route('beranda') }}" target="_blank" rel="noopener">Lihat situs</a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="btn btn-yellow btn-sm" type="submit">Keluar</button>
        </form>
      </div>
    </div>
  </aside>
  <div class="adm-shade" id="adm-shade" hidden></div>

  <main class="adm-main" id="konten">
    @yield('content')
  </main>
</div>

<div class="modal" id="modal" role="dialog" aria-modal="true" aria-label="Pratinjau"></div>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
{{-- SweetAlert2 v11.26.35 (MIT), disimpan lokal di public/vendor: dialog konfirmasi dan notifikasi admin. --}}
<script src="{{ asset('vendor/sweetalert2/sweetalert2.min.js') }}?v=11.26.35"></script>
<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
</body>
</html>
