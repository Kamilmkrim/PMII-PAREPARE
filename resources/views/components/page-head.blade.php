@props(['halaman' => null, 'crumb', 'title' => null, 'text' => null, 'seed' => 47, 'kind' => 'crowd'])
@php
  // Judul, teks, dan gambar latar bisa diubah di admin "Teks & gambar situs" (config organisasi.halaman.*).
  $h = $halaman ? config("organisasi.halaman.$halaman", []) : [];
  $judul = $h['judul'] ?? $title;
  $teks = $h['teks'] ?? $text;
  $gambar = ! empty($h['gambar']) ? \Illuminate\Support\Facades\Storage::disk('public')->url($h['gambar']) : null;
@endphp
<section class="page-head">
  <div class="ph-photo"><x-foto :kind="$kind" :seed="$seed" :src="$gambar" :eager="true" /></div>
  <div class="container">
    <div class="crumb"><a href="{{ route('beranda') }}">Beranda</a> / {{ $crumb }}</div>
    <h1>{{ $judul }}</h1>
    @if ($teks)<p>{{ $teks }}</p>@endif
  </div>
</section>
