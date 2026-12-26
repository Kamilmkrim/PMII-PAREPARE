@extends('layouts.app', ['title' => $buku->judul, 'meta' => [
    'description' => $buku->penulis . ' · ' . $buku->deskripsi, 'gambar' => $buku->gambar, 'type' => 'book',
]])

@section('content')
<section class="section">
  <div class="container">
    <a class="back" href="{{ route('perpus') }}">← Kembali ke perpustakaan</a>
    <div class="detail">
      @include('partials.spine', ['b' => $buku, 'besar' => true])
      <div>
        <span class="badge b-soft">{{ $buku->kategori }}</span>
        <h1 style="font-size:clamp(30px,4vw,44px);font-weight:800;margin:16px 0 8px;letter-spacing:-.02em">{{ $buku->judul }}</h1>
        <p class="lead" style="margin-top:0">{{ $buku->deskripsi }}</p>
        <dl>
          <dt>Penulis</dt><dd>{{ $buku->penulis }}</dd>
          <dt>Penerbit</dt><dd>{{ $buku->penerbit }}</dd>
          <dt>Tahun</dt><dd>{{ $buku->tahun }}</dd>
          <dt>Kategori</dt><dd>{{ $buku->kategori }}</dd>
        </dl>
        <div class="btns">
          <button type="button" class="btn btn-blue" data-toast="Fitur pinjam belum aktif">Pinjam Koleksi</button>
          <button type="button" class="btn btn-ghost" data-toast="Fitur unduh belum aktif">Unduh</button>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
