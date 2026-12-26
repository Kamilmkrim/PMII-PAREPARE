@extends('layouts.app', ['title' => 'Galeri'])

@section('content')
<x-page-head crumb="Galeri" title="Galeri Dokumentasi"
  text="Dokumentasi kegiatan kaderisasi, kajian, dan aksi organisasi." :seed="909" kind="outdoor" />

<section class="section">
  <div class="container">
    <div class="toolbar">
      @include('partials.chips', ['opsi' => \App\Models\Pilihan::daftar('kategori_galeri'), 'aktif' => $kat, 'param' => 'kat', 'route' => 'galeri'])
    </div>
    @if ($galeri->isEmpty())
      <div class="empty">Belum ada foto pada kategori ini.</div>
    @else
      <div class="gallery">
        @foreach ($galeri as $g)
          @include('partials.tile', ['g' => $g])
        @endforeach
      </div>
    @endif
  </div>
</section>
@endsection
