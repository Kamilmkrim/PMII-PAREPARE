@extends('layouts.app', ['title' => 'Beranda'])

@section('content')
@php
  $hero = config('organisasi.hero');
  $terdekat = $agenda->first();
  $ukuran = fn ($s) => @getimagesize(\Illuminate\Support\Facades\Storage::disk('public')->path($s->gambar)) ?: [1920, 1080];
@endphp
<section @class(['hero', 'has-photo' => $slides->isNotEmpty()]) aria-labelledby="hero-title" @if ($slides->count() > 1) data-hero-slider @endif>
  @if ($slides->isNotEmpty())
    {{-- Foto latar dekoratif. Pergantian kubus 3D diatur public/js/app.js. --}}
    <div class="hero-stage" aria-hidden="true">
      @foreach ($slides as $i => $s)
        @php [$w, $h] = $ukuran($s); @endphp
        <figure class="hero-face {{ $i === 0 ? 'is-on' : '' }}">
          <img src="{{ $s->gambarUrl() }}" alt="" width="{{ $w }}" height="{{ $h }}" decoding="async"
               @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif>
        </figure>
      @endforeach
    </div>
  @endif
  <div class="container hero-grid">
    <div class="hero-copy">
      <p class="hero-kicker">{{ config('organisasi.cabang') }}</p>
      <h1 id="hero-title">{{ config('organisasi.nama') }}</h1>
      <p class="hero-lead">{{ $hero['lead'] }}</p>
      <p class="hero-motto">“{{ $hero['motto'] }}”</p>
      <div class="hero-btns">
        @if ($terdekat)
          <a class="btn btn-yellow" href="{{ route('agenda.show', $terdekat) }}">Lihat agenda terdekat</a>
        @else
          <a class="btn btn-yellow" href="{{ route('agenda') }}">Lihat jadwal kegiatan</a>
        @endif
        <a class="btn btn-outline" href="#profil">Profil dan sejarah</a>
      </div>
    </div>

    <aside class="hero-agenda" aria-label="Agenda terdekat">
      <p class="hero-agenda-label">Agenda terdekat</p>
      @if ($terdekat)
        <a class="hero-agenda-body" href="{{ route('agenda.show', $terdekat) }}">
          <span class="hero-date">
            <b>{{ $terdekat->tanggal->format('d') }}</b>
            <span>{{ $terdekat->tanggal->translatedFormat('M Y') }}</span>
          </span>
          <span class="hero-agenda-text">
            <strong>{{ $terdekat->judul }}</strong>
            <span>{{ $terdekat->tanggal->translatedFormat('l') }}, {{ $terdekat->waktu }}</span>
            <span>{{ $terdekat->lokasi }}</span>
          </span>
        </a>
        <p class="hero-agenda-more">
          {{ $terdekat->tanggal->isToday() ? 'Berlangsung hari ini.' : $terdekat->tanggal->diffForHumans(today(), ['syntax' => \Carbon\CarbonInterface::DIFF_RELATIVE_TO_NOW, 'parts' => 1]) . '.' }}
          <a href="{{ route('agenda') }}">Semua agenda</a>
        </p>
      @else
        <p class="hero-agenda-empty">Belum ada agenda yang dijadwalkan.</p>
        <p class="hero-agenda-more"><a href="{{ route('agenda', ['status' => 'selesai']) }}">Lihat kegiatan yang sudah terlaksana</a></p>
      @endif
    </aside>
  </div>
</section>

<section class="section" id="profil">
  <div class="container">
    <div class="head">
      <span class="eyebrow">Profil Organisasi</span>
      <h2>Mengenal Kami Lebih Dekat</h2>
    </div>
    <div class="tabs" role="tablist">
      @foreach (config('organisasi.profil') as $i => $t)
        <button type="button" class="tabbtn {{ $i === 0 ? 'on' : '' }}" role="tab" aria-selected="{{ $i === 0 ? 'true' : 'false' }}">{{ $t['tab'] }}</button>
      @endforeach
    </div>
    @foreach (config('organisasi.profil') as $i => $t)
      <div class="profile-grid" data-tabpanel role="tabpanel" @if($i !== 0) hidden @endif>
        <div class="photo"><x-foto :kind="$t['foto'][0]" :seed="$t['foto'][1]" :label="$t['judul']" /></div>
        <div class="profile-text">
          <h3>{{ $t['judul'] }}</h3>
          {!! $t['isi'] !!}
          @if ($t['ttd'])<div class="sig">{!! $t['ttd'] !!}</div>@endif
        </div>
      </div>
    @endforeach
  </div>
</section>

@php($angka = array_filter(['kader' => $stat['kader'], 'komisariat' => $stat['komisariat'], 'rayon' => $stat['rayon']]))
<section class="jaringan" aria-labelledby="jaringan-title">
  <div class="container jaringan-grid">
    <div class="jaringan-intro">
      <p class="jaringan-kicker">Jaringan kader</p>
      <h2 id="jaringan-title">Satu cabang, {{ $stat['komisariat'] }} komisariat</h2>
      <p>Kader PMII berhimpun di komisariat dan rayon di kampus-kampus {{ config('organisasi.kota') }}. Jumlah komisariat dan rayon mengikuti profil resmi PC PMII Kota Parepare.</p>
    </div>

    <div class="jaringan-data">
      <dl class="jaringan-list" style="--kolom: {{ count($angka) }}">
        @if ($stat['kader'])
          <div>
            <dt><b data-hitung="{{ $stat['kader'] }}">{{ $stat['kader'] }}</b> Kader aktif</dt>
            <dd>Tercatat di data anggota cabang</dd>
          </div>
        @endif
        <div>
          <dt><b data-hitung="{{ $stat['komisariat'] }}">{{ $stat['komisariat'] }}</b> Komisariat</dt>
          <dd>Termasuk {{ \App\Models\Pilihan::daftar('komisariat')[0] ?? 'komisariat kampus' }}</dd>
        </div>
        <div>
          <dt><b data-hitung="{{ $stat['rayon'] }}">{{ $stat['rayon'] }}</b> Rayon</dt>
          <dd>Di antaranya {{ collect(\App\Models\Pilihan::daftar('rayon'))->map(fn ($r) => \Illuminate\Support\Str::of($r)->after('Rayon ')->before(' IAIN'))->join(', ', ', dan ') }}</dd>
        </div>
      </dl>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="head-row">
      <div class="head"><span class="eyebrow">Kabar Terbaru</span><h2>Kabar Pergerakan</h2></div>
      <a class="btn btn-ghost btn-sm" href="{{ route('blog') }}">Lihat semua artikel</a>
    </div>
    <div class="grid-3">
      @foreach ($artikel as $a)
        @include('partials.artikel-card', ['a' => $a])
      @endforeach
    </div>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <div class="head-row">
      <div class="head"><span class="eyebrow">Jadwal</span><h2>Agenda Mendatang</h2></div>
      <a class="btn btn-ghost btn-sm" href="{{ route('agenda') }}">Lihat semua agenda</a>
    </div>
    @forelse ($agenda as $e)
      @include('partials.event', ['e' => $e])
    @empty
      <div class="empty">Belum ada agenda mendatang.</div>
    @endforelse
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="head center">
      <span class="eyebrow">Jenjang</span>
      <h2>Jenjang Kaderisasi</h2>
      <p class="lead">Empat tahap pembentukan kader yang dirancang bertahap, dari pengenalan hingga tingkat nasional.</p>
    </div>
    <div class="steps">
      @foreach (config('organisasi.jenjang_kaderisasi') as $i => $j)
        <button type="button" class="step" data-dialog="jenjang-{{ $i }}">
          <span class="step-no">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
          <h3>{{ $j['kode'] }}</h3>
          <p>{{ $j['ringkas'] }}</p>
          <span class="step-more">Klik untuk detail →</span>
          @unless ($loop->last)<span class="step-arrow"></span>@endunless
        </button>
        <template id="jenjang-{{ $i }}">
          <div class="dialog-text">
            <span class="eyebrow">Jenjang {{ $i + 1 }} dari {{ $loop->count }}</span>
            <h3>{{ $j['kode'] }} · {{ $j['nama'] }}</h3>
            <p>{{ $j['detail'] }}</p>
            <a class="btn btn-blue btn-sm" href="{{ route('agenda') }}">Lihat jadwal pelatihan</a>
          </div>
        </template>
      @endforeach
    </div>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <div class="head-row">
      <div class="head"><span class="eyebrow">Dokumentasi</span><h2>Galeri Pilihan</h2></div>
      <a class="btn btn-ghost btn-sm" href="{{ route('galeri') }}">Buka galeri</a>
    </div>
    <div class="gallery">
      @forelse ($galeri as $g)
        @include('partials.tile', ['g' => $g])
      @empty
        <div class="empty" style="grid-column:1/-1">Dokumentasi kegiatan belum diunggah.</div>
      @endforelse
    </div>
  </div>
</section>

<section class="cta">
  <div class="container cta-inner">
    <div>
      <span class="eyebrow">Bergabung</span>
      <h2>Jadilah Bagian dari Pergerakan</h2>
      <p>Ikuti kaderisasi, kajian, dan kegiatan sosial bersama kami. Informasi pendaftaran akan diumumkan melalui agenda.</p>
    </div>
    <a class="btn btn-blue" href="{{ route('agenda') }}">Lihat Agenda</a>
  </div>
</section>
@endsection
