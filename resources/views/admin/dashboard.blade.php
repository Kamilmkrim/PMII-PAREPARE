@extends('layouts.admin', ['title' => 'Dasbor'])

@section('content')
<div class="admin-head">
  <div>
    <h1>Dasbor</h1>
    <p>Halo, {{ auth()->user()->name }}. Kelola isi website dari menu di samping.</p>
  </div>
</div>

<div class="admin-stats">
  @foreach ($hitung as $key => $h)
    <a class="kstat" href="{{ route('admin.index', $key) }}"><small>{{ $h['label'] }}</small><b>{{ $h['jumlah'] }}</b></a>
  @endforeach
  <div class="kstat"><small>Alumni</small><b>{{ $alumni }}</b></div>
</div>

<div class="admin-cols">
  <section class="panel">
    <div class="panel-head"><h2>Agenda mendatang</h2><a class="btn btn-ghost btn-sm" href="{{ route('admin.create', 'agenda') }}">+ Agenda</a></div>
    @forelse ($agenda as $e)
      <a class="panel-row" href="{{ route('admin.edit', ['agenda', $e->id]) }}">
        <span>{{ $e->judul }}</span><small>{{ $e->tanggal->translatedFormat('d M Y') }}</small>
      </a>
    @empty
      <p class="panel-empty">Belum ada agenda mendatang.</p>
    @endforelse
  </section>
  <section class="panel">
    <div class="panel-head"><h2>Artikel terbaru</h2><a class="btn btn-ghost btn-sm" href="{{ route('admin.create', 'artikel') }}">+ Artikel</a></div>
    @forelse ($artikel as $a)
      <a class="panel-row" href="{{ route('admin.edit', ['artikel', $a->id]) }}">
        <span>{{ $a->judul }}</span><small>{{ $a->tanggal->translatedFormat('d M Y') }}</small>
      </a>
    @empty
      <p class="panel-empty">Belum ada artikel.</p>
    @endforelse
  </section>
</div>
@endsection
