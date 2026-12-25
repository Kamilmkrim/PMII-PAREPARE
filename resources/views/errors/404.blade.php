@extends('layouts.app', ['title' => 'Halaman tidak ditemukan'])

@section('content')
<section class="empty-page">
  <div class="container">
    <h1>404</h1>
    <p class="lead" style="margin:12px auto 28px">Halaman yang Anda cari tidak ditemukan.</p>
    <a class="btn btn-yellow" href="{{ route('beranda') }}">Kembali ke beranda</a>
  </div>
</section>
@endsection
