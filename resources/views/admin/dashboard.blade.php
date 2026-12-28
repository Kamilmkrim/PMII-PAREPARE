@extends('layouts.admin', ['title' => 'Dasbor'])

@section('content')
<div class="adm-head">
  <div>
    <p class="adm-date">{{ now()->translatedFormat('l, d F Y') }}</p>
    <h1>Selamat datang, {{ auth()->user()->name }}</h1>
    <p>Apa yang ingin Anda perbarui di website hari ini?</p>
  </div>
</div>

<div class="quick" aria-label="Tindakan cepat">
  <a class="quick-main" href="{{ route('admin.create', 'artikel') }}">
    <b>Tulis artikel</b>
    <span>Berita, opini, esai, atau puisi kader</span>
  </a>
  <a href="{{ route('admin.create', 'agenda') }}">
    <b>Tambah agenda</b>
    <span>Muncul di kotak "Agenda terdekat" beranda</span>
  </a>
  <a href="{{ route('admin.create', 'galeri') }}">
    <b>Unggah foto</b>
    <span>Dokumentasi kegiatan untuk galeri</span>
  </a>
</div>

<div class="dash-grid">
  <section class="panel" aria-labelledby="isi-title">
    <div class="panel-head"><h2 id="isi-title">Isi website</h2></div>
    <ul class="isi-list">
      @foreach ($isi as $key => $r)
        <li>
          <a class="isi-name" href="{{ route('admin.index', $key) }}">
            <b>{{ $r['jumlah'] }}</b>
            <span>{{ $r['label'] }}<small>{{ $r['terakhir'] ? 'Diperbarui ' . \Illuminate\Support\Carbon::parse($r['terakhir'])->diffForHumans() : 'Belum ada data' }}</small></span>
          </a>
          <a class="linkbtn" href="{{ route('admin.create', $key) }}" aria-label="Tambah {{ $r['singular'] }}">+ Tambah</a>
        </li>
      @endforeach
    </ul>
  </section>

  <section class="panel todo" aria-labelledby="todo-title">
    <div class="panel-head"><h2 id="todo-title">Perlu perhatian</h2><span class="adm-count">{{ count($perhatian) }}</span></div>
    @forelse ($perhatian as [$teks, $url, $aksi, $penting])
      <div @class(['todo-row', 'is-urgent' => $penting])>
        <p>{{ $teks }}</p>
        <a class="btn btn-sm {{ $penting ? 'btn-blue' : 'btn-ghost' }}" href="{{ $url }}">{{ $aksi }}</a>
      </div>
    @empty
      <p class="panel-empty">Semua beres. Tidak ada yang perlu dibenahi.</p>
    @endforelse
  </section>
</div>

<section class="panel" aria-labelledby="pengunjung-title">
  <div class="panel-head"><h2 id="pengunjung-title">Pengunjung situs</h2></div>
  <div class="dash-angka dash-angka-4">
    <div><b>{{ number_format($pengunjung['hari_ini'], 0, ',', '.') }}</b><span>Hari ini</span></div>
    <div><b>{{ number_format($pengunjung['pekan'], 0, ',', '.') }}</b><span>7 hari terakhir</span></div>
    <div><b>{{ number_format($pengunjung['bulan'], 0, ',', '.') }}</b><span>30 hari terakhir</span></div>
    <div><b>{{ number_format($pengunjung['total'], 0, ',', '.') }}</b><span>Total{{ $pengunjung['sejak'] ? ' sejak ' . \Illuminate\Support\Carbon::parse($pengunjung['sejak'])->translatedFormat('d M Y') : '' }}</span></div>
  </div>
  @if ($pengunjung['halaman']->isNotEmpty())
    <div class="tscroll">
      <table class="dash-tabel">
        <thead><tr><th>Halaman (30 hari terakhir)</th><th>Dibuka</th></tr></thead>
        <tbody>
          @foreach ($pengunjung['halaman'] as $h)
            <tr><td>{{ $h['label'] }}</td><td>{{ number_format($h['n'], 0, ',', '.') }} kali</td></tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <p class="panel-empty">Belum ada kunjungan tercatat. Angka bertambah setiap kali halaman publik dibuka.</p>
  @endif
  @if ($pengunjung['artikel']->isNotEmpty())
    <h3 class="dash-sub">Artikel paling banyak dibaca</h3>
    @foreach ($pengunjung['artikel'] as $a)
      <a class="panel-row" href="{{ route('admin.edit', ['artikel', $a->id]) }}">
        <span class="what">{{ $a->judul }}<small>Dilihat {{ number_format($a->dilihat, 0, ',', '.') }} kali</small></span>
      </a>
    @endforeach
  @endif
  <p class="dash-catatan">Yang dihitung adalah berapa kali halaman publik dibuka. Kunjungan dari akun yang sedang login dan dari bot tidak dihitung.</p>
</section>

<section class="panel" aria-labelledby="db-kader-title">
  <div class="panel-head">
    <h2 id="db-kader-title">Database kader</h2>
    <a class="linkbtn" href="{{ route('admin.akun-wilayah') }}">Akun komisariat &amp; rayon</a>
  </div>
  <div class="dash-angka">
    <a href="{{ route('admin.index', ['kader', 'status' => 'aktif']) }}"><b>{{ $kaderRingkas['aktif'] }}</b><span>Kader aktif tervalidasi</span></a>
    <a href="{{ route('admin.index', ['kader', 'status' => 'menunggu']) }}" @class(['is-urgent' => $kaderRingkas['menunggu']])><b>{{ $kaderRingkas['menunggu'] }}</b><span>Menunggu verifikasi</span></a>
    <a href="{{ route('admin.index', 'alumni') }}"><b>{{ $kaderRingkas['alumni'] }}</b><span>Alumni</span></a>
  </div>
  @if ($perKomisariat->isNotEmpty())
    <div class="tscroll">
      <table class="dash-tabel">
        <thead><tr><th>Komisariat</th><th>Rayon</th><th>Kader aktif</th><th>Menunggu</th><th>Akun login</th></tr></thead>
        <tbody>
          @foreach ($perKomisariat as $k)
            <tr>
              <td><a class="f-link" href="{{ route('admin.index', ['kader', 'komisariat' => $k['nama']]) }}">{{ $k['nama'] }}</a></td>
              <td>{{ $k['rayon'] }}</td>
              <td>{{ $k['aktif'] }}</td>
              <td>@if ($k['menunggu'])<a class="lencana lencana-menunggu" href="{{ route('admin.index', ['kader', 'komisariat' => $k['nama'], 'status' => 'menunggu']) }}">{{ $k['menunggu'] }}</a>@else 0 @endif</td>
              <td>{{ $k['akun'] ? 'Sudah' : 'Belum' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
  <h3 class="dash-sub">Validasi terbaru</h3>
  @forelse ($validasiTerbaru as $v)
    <a class="panel-row" href="{{ route('admin.edit', ['kader', $v->id]) }}">
      <span class="what">{{ $v->nama }}<small>{{ $v->rayon ?? $v->komisariat }} · divalidasi {{ $v->divalidasi_nama }} · {{ $v->divalidasi_pada->diffForHumans() }}</small></span>
    </a>
  @empty
    <p class="panel-empty">Belum ada data kader yang divalidasi.</p>
  @endforelse
</section>

<div class="admin-cols">
  <section class="panel" aria-labelledby="agenda-title">
    <div class="panel-head"><h2 id="agenda-title">Agenda mendatang</h2><a class="linkbtn" href="{{ route('admin.index', 'agenda') }}">Semua agenda</a></div>
    @forelse ($agenda as $e)
      <a class="panel-row" href="{{ route('admin.edit', ['agenda', $e->id]) }}">
        <span class="when"><b>{{ $e->tanggal->format('d') }}</b>{{ $e->tanggal->translatedFormat('M') }}</span>
        <span class="what">{{ $e->judul }}<small>{{ $e->lokasi }}</small></span>
      </a>
    @empty
      <div class="panel-empty">
        <p>Belum ada agenda yang dijadwalkan.</p>
        <a class="btn btn-blue btn-sm" href="{{ route('admin.create', 'agenda') }}">Tambah agenda</a>
      </div>
    @endforelse
  </section>
  <section class="panel" aria-labelledby="artikel-title">
    <div class="panel-head"><h2 id="artikel-title">Artikel terbaru</h2><a class="linkbtn" href="{{ route('admin.index', 'artikel') }}">Semua artikel</a></div>
    @forelse ($artikel as $a)
      <a class="panel-row" href="{{ route('admin.edit', ['artikel', $a->id]) }}">
        <span class="what">{{ $a->judul }}<small>{{ $a->kategori }} · {{ $a->tanggal->translatedFormat('d M Y') }}</small></span>
      </a>
    @empty
      <div class="panel-empty">
        <p>Belum ada artikel.</p>
        <a class="btn btn-blue btn-sm" href="{{ route('admin.create', 'artikel') }}">Tulis artikel</a>
      </div>
    @endforelse
  </section>
</div>
@endsection
