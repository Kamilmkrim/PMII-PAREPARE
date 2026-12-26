@extends('layouts.app', ['title' => 'Perpustakaan'])

@section('content')
<x-page-head crumb="Perpustakaan" title="Perpustakaan"
  text="Koleksi buku dan bacaan yang dapat diakses oleh seluruh kader." :seed="333" kind="class" />

<section class="section">
  <div class="container">
    <div class="toolbar">
      <form class="search" method="GET" action="{{ route('perpus') }}" role="search">
        @if ($kat)<input type="hidden" name="kat" value="{{ $kat }}">@endif
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul atau penulis..." aria-label="Cari koleksi">
      </form>
      @include('partials.chips', ['opsi' => \App\Models\Pilihan::daftar('kategori_buku'), 'aktif' => $kat, 'param' => 'kat', 'route' => 'perpus'])
    </div>

    <div class="grid-4">
      @forelse ($buku as $b)
        <a class="book" href="{{ route('perpus.show', $b) }}">
          @include('partials.spine', ['b' => $b])
          <h3>{{ $b->judul }}</h3>
          <p>{{ $b->penulis }} · {{ $b->tahun }}</p>
          <span class="badge b-soft" style="margin-top:auto">Lihat Detail</span>
        </a>
      @empty
        <div class="empty" style="grid-column:1/-1">Koleksi tidak ditemukan.</div>
      @endforelse
    </div>
  </div>
</section>
@endsection
