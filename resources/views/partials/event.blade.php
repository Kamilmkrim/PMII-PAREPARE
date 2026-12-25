@php($past = $e->sudahLewat())
<div class="event {{ $past ? 'past' : '' }}">
  <div class="date"><b>{{ $e->tanggal->format('d') }}</b><span>{{ $e->tanggal->translatedFormat('M Y') }}</span></div>
  <div class="ev-img"><x-foto :kind="$e->foto" :seed="700 + $e->id" :src="$e->gambarUrl()" /></div>
  <div>
    <div class="pills">
      <span class="badge b-soft">{{ $e->kategori }}</span>
      <span class="badge {{ $past ? 'b-done' : 'b-yellow' }}">{{ $past ? 'Sudah Terlaksana' : 'Akan Datang' }}</span>
    </div>
    <h3>{{ $e->judul }}</h3>
    <div class="info"><span>{{ $e->tanggal->translatedFormat('l') }}, {{ $e->waktu }}</span><span>Oleh: {{ $e->penyelenggara }}</span><span>{{ $e->lokasi }}</span></div>
  </div>
  <a class="btn btn-ghost btn-sm" href="{{ route('agenda.show', $e) }}">Lihat Detail</a>
</div>
