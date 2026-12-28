@extends('layouts.admin', ['title' => 'Dasbor'])

@section('content')
<div class="adm-head">
  <div>
    <p class="adm-date">{{ now()->translatedFormat('l, d F Y') }}</p>
    <h1>{{ $u->wilayah() ?? 'Akun belum terhubung' }}</h1>
    <p>Selamat datang, {{ $u->name }}. @if ($u->peran === 'rayon' && $u->komisariat()) Rayon di bawah {{ $u->komisariat() }}. @endif</p>
  </div>
</div>

@if (! $u->wilayah())
  <div class="alert" role="alert">Akun ini belum terhubung ke komisariat atau rayon mana pun. Hubungi super admin.</div>
@endif

<div class="dash-angka">
  <a href="{{ route('admin.index', ['kader', 'status' => 'menunggu']) }}" @class(['is-urgent' => $ringkas['menunggu']])><b>{{ $ringkas['menunggu'] }}</b><span>Menunggu verifikasi</span></a>
  <a href="{{ route('admin.index', ['kader', 'status' => 'aktif']) }}"><b>{{ $ringkas['aktif'] }}</b><span>Kader aktif tervalidasi</span></a>
  <a href="{{ route('admin.index', 'galeri') }}"><b>{{ $ringkas['galeri'] }}</b><span>Foto galeri saya</span></a>
</div>

<div class="admin-cols">
  <section class="panel" aria-labelledby="antre-title">
    <div class="panel-head"><h2 id="antre-title">Pengajuan menunggu verifikasi</h2><a class="linkbtn" href="{{ route('admin.index', ['kader', 'status' => 'menunggu']) }}">Semua</a></div>
    @forelse ($antrean as $k)
      <a class="panel-row" href="{{ route('admin.edit', ['kader', $k->id]) }}">
        <span class="what">{{ $k->nama }}<small>{{ $k->rayon ?? 'Belum masuk rayon' }} · dikirim {{ $k->created_at->diffForHumans() }}</small></span>
      </a>
    @empty
      <p class="panel-empty">Tidak ada pengajuan yang menunggu. Semua sudah diperiksa.</p>
    @endforelse
  </section>

  <section class="panel" aria-labelledby="valid-title">
    <div class="panel-head"><h2 id="valid-title">Validasi terbaru</h2></div>
    @forelse ($validasiTerbaru as $k)
      <a class="panel-row" href="{{ route('admin.edit', ['kader', $k->id]) }}">
        <span class="what">{{ $k->nama }}<small>Divalidasi {{ $k->divalidasi_nama }} · {{ $k->divalidasi_pada->diffForHumans() }}</small></span>
      </a>
    @empty
      <p class="panel-empty">Belum ada kader yang divalidasi.</p>
    @endforelse
  </section>
</div>

@if ($perRayon->isNotEmpty())
  <section class="panel" aria-labelledby="rayon-title">
    <div class="panel-head"><h2 id="rayon-title">Kader per rayon</h2></div>
    <div class="tscroll">
      <table class="dash-tabel">
        <thead><tr><th>Rayon</th><th>Kader aktif</th><th>Menunggu</th></tr></thead>
        <tbody>
          @foreach ($perRayon as $b)
            <tr>
              <td>@if ($b['nama'] !== 'Belum masuk rayon')<a class="f-link" href="{{ route('admin.index', ['kader', 'rayon' => $b['nama']]) }}">{{ $b['nama'] }}</a>@else {{ $b['nama'] }} @endif</td>
              <td>{{ $b['aktif'] }}</td>
              <td>@if ($b['menunggu'])<span class="lencana lencana-menunggu">{{ $b['menunggu'] }}</span>@else 0 @endif</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
@endif
@endsection
