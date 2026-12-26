@extends('layouts.app', ['title' => 'Agenda'])

@section('content')
<x-page-head crumb="Agenda" title="Agenda Kegiatan"
  text="Daftar kegiatan Pengurus Cabang, lengkap dengan kategori dan status." :seed="120" kind="class" />

<section class="section">
  <div class="container">
    <div class="toolbar">
      <div class="seg">
        @foreach (['semua' => 'Semua', 'akan' => 'Akan Datang', 'selesai' => 'Sudah Terlaksana'] as $v => $l)
          <a class="{{ $status === $v ? 'on' : '' }}"
             href="{{ route('agenda', array_filter(['status' => $v === 'semua' ? null : $v, 'kat' => $kat])) }}">{{ $l }}</a>
        @endforeach
      </div>
      @include('partials.chips', ['opsi' => \App\Models\Pilihan::daftar('kategori_agenda'), 'aktif' => $kat, 'param' => 'kat', 'route' => 'agenda'])
    </div>

    @forelse ($agenda as $e)
      @include('partials.event', ['e' => $e])
    @empty
      <div class="empty">Tidak ada agenda yang sesuai dengan filter.</div>
    @endforelse
  </div>
</section>
@endsection
