@extends('layouts.app', ['title' => $agenda->judul, 'meta' => [
    'description' => $agenda->tanggal->translatedFormat('l, d F Y') . ' · ' . $agenda->lokasi . '. ' . ($agenda->deskripsi ?: 'Kegiatan ' . $agenda->penyelenggara . '.'),
    'gambar' => $agenda->gambar,
]])

@section('content')
@php($past = $agenda->sudahLewat())
<section class="section">
  <div class="container article-page baca">
    <header class="baca-kepala">
      <a class="back" href="{{ route('agenda') }}">← Kembali ke agenda</a>
      <div class="pills" style="display:flex;gap:8px;flex-wrap:wrap">
        <span class="badge b-soft">{{ $agenda->kategori }}</span>
        <span class="badge {{ $past ? 'b-done' : 'b-yellow' }}">{{ $past ? 'Sudah Terlaksana' : 'Akan Datang' }}</span>
      </div>
      <h1>{{ $agenda->judul }}</h1>
    </header>

    <aside class="baca-samping baca-samping-atas" aria-label="Info kegiatan">
    <dl class="ev-facts">
      <div><dt>Tanggal</dt><dd>{{ $agenda->tanggal->translatedFormat('l, d F Y') }}</dd></div>
      <div><dt>Waktu</dt><dd>{{ $agenda->waktu }}</dd></div>
      <div><dt>Lokasi</dt><dd>{{ $agenda->lokasi }}</dd></div>
      <div><dt>Penyelenggara</dt><dd>{{ $agenda->penyelenggara }}</dd></div>
    </dl>
    @include('partials.share', ['url' => route('agenda.show', $agenda), 'judul' => $agenda->judul])
    </aside>

    <div class="baca-utama">
    <div class="cover"><x-foto :kind="$agenda->foto" :seed="700 + $agenda->id" :src="$agenda->gambarUrl()" :label="$agenda->judul" eager /></div>
    <figcaption>{{ $agenda->gambar ? 'Dokumentasi kegiatan.' : 'Foto ilustrasi.' }}</figcaption>

    <div class="body">
      @if ($agenda->deskripsi)
        @foreach (preg_split('/\R\s*\R/', $agenda->deskripsi) as $p)
          <p>{{ $p }}</p>
        @endforeach
      @else
        <p>Informasi lengkap kegiatan ini akan diumumkan kemudian.</p>
      @endif
    </div>
    </div>
  </div>
</section>

@if ($lain->isNotEmpty())
<section class="section alt">
  <div class="container">
    <div class="head"><span class="eyebrow">Jadwal</span><h2>Agenda Mendatang Lainnya</h2></div>
    @foreach ($lain as $e)
      @include('partials.event', ['e' => $e])
    @endforeach
  </div>
</section>
@endif
@endsection
