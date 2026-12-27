@props(['halaman' => null, 'crumb', 'title' => null, 'text' => null, 'seed' => 47, 'kind' => 'crowd'])
@php
  // Judul, teks, dan gambar latar bisa diubah di admin "Teks & gambar situs" (config organisasi.halaman.*).
  // Tanpa gambar dari admin, latarnya logo PC PMII Kota Parepare.
  $h = $halaman ? config("organisasi.halaman.$halaman", []) : [];
  $judul = $h['judul'] ?? $title;
  $teks = $h['teks'] ?? $text;
  $gambar = ! empty($h['gambar']) ? \Illuminate\Support\Facades\Storage::disk('public')->url($h['gambar']) : null;
@endphp
<section @class(['page-head', 'page-head-logo' => ! $gambar])>
  @if ($gambar)
    <div class="ph-photo"><x-foto :kind="$kind" :seed="$seed" :src="$gambar" :eager="true" /></div>
  @else
    <img class="ph-logo" src="{{ asset('ikon/logo-latar-halaman.webp') }}" alt="" aria-hidden="true" width="1000" height="320" decoding="async">
  @endif
  <div class="container">
    <div class="crumb"><a href="{{ route('beranda') }}">Beranda</a> / {{ $crumb }}</div>
    <h1>{{ $judul }}</h1>
    @if ($teks)<p>{{ $teks }}</p>@endif
  </div>
</section>
