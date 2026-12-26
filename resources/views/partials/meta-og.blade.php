{{-- Deskripsi halaman dan pratinjau tautan (Open Graph + Twitter) untuk WhatsApp, Facebook, Telegram, X. --}}
@php
  $meta = $meta ?? [];
  $halamanKunci = ['blog' => 'blog', 'agenda' => 'agenda', 'galeri' => 'galeri', 'pengurus' => 'pengurus', 'kader' => 'kader', 'perpus' => 'perpus'][request()->route()?->getName()] ?? null;
  $ogJudul = ($title ?? 'Beranda') === 'Beranda' ? config('organisasi.nama') . ': ' . config('organisasi.cabang_singkat') : ($title . ' · ' . config('organisasi.nama'));
  $ogDesk = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(
      $meta['description'] ?? ($halamanKunci ? config("organisasi.halaman.$halamanKunci.teks") : null) ?? config('organisasi.deskripsi')
  ))), 180);
  $ogGambar = \App\Support\OgGambar::url($meta['gambar'] ?? (($halamanKunci && config("organisasi.halaman.$halamanKunci.gambar")) ? config("organisasi.halaman.$halamanKunci.gambar") : null));
  $ogUrl = request()->url();
@endphp
<meta name="description" content="{{ $ogDesk }}">
<link rel="canonical" href="{{ $ogUrl }}">
<meta property="og:site_name" content="{{ config('organisasi.nama') }}">
<meta property="og:locale" content="id_ID">
<meta property="og:type" content="{{ $meta['type'] ?? 'website' }}">
<meta property="og:title" content="{{ $ogJudul }}">
<meta property="og:description" content="{{ $ogDesk }}">
<meta property="og:url" content="{{ $ogUrl }}">
<meta property="og:image" content="{{ $ogGambar }}">
<meta property="og:image:secure_url" content="{{ $ogGambar }}">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ $title ?? config('organisasi.nama') }}">
@if (!empty($meta['terbit']))
<meta property="article:published_time" content="{{ $meta['terbit']->toIso8601String() }}">
@endif
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $ogJudul }}">
<meta name="twitter:description" content="{{ $ogDesk }}">
<meta name="twitter:image" content="{{ $ogGambar }}">
