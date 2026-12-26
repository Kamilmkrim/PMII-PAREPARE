@extends('layouts.app', ['title' => 'Struktur Pengurus'])

@php
  $judulBagian = ['Badan Pengurus Harian' => 'Badan Pengurus Harian', 'Biro' => 'Biro-biro', 'Badan Semi Otonom' => 'Badan Semi Otonom'];
  $idBagian = fn ($b) => \Illuminate\Support\Str::slug($b);
@endphp

@section('content')
<x-page-head crumb="Struktur Pengurus" title="Struktur Pengurus"
  text="Susunan Pengurus Cabang PMII Kota Parepare masa khidmat 2026–2027." :seed="47" />

<section class="section">
  <div class="container">
    @if ($bagian->isEmpty())
      <p class="panel-empty">Susunan pengurus belum diisi.</p>
    @else
      <nav class="org-jump" aria-label="Bagian struktur">
        @foreach ($bagian as $nama => $grup)
          <a href="#{{ $idBagian($nama) }}">{{ $judulBagian[$nama] ?? $nama }} <span>{{ $grup->flatten()->count() }}</span></a>
        @endforeach
      </nav>

      @foreach ($bagian as $nama => $grup)
        <section class="org-bagian" id="{{ $idBagian($nama) }}" aria-labelledby="judul-{{ $idBagian($nama) }}">
          <header class="org-head">
            <h2 id="judul-{{ $idBagian($nama) }}">{{ $judulBagian[$nama] ?? $nama }}</h2>
            <p>{{ $nama === 'Biro' ? $grup->count() . ' biro, ' : '' }}{{ $grup->flatten()->count() }} orang</p>
          </header>

          @if ($nama === 'Biro')
            <div class="biro-grid">
              @foreach ($grup as $biro => $orang)
                @php($koor = $orang->first(fn ($p) => $p->jabatan === 'Koordinator'))
                <article class="biro">
                  <h3>{{ $biro }}</h3>
                  @if ($koor)
                    <div class="biro-koor">
                      <span class="org-av sm">@if ($koor->gambarUrl())<img src="{{ $koor->gambarUrl() }}" alt="" width="48" height="48" loading="lazy">@else{{ $koor->inisial() }}@endif</span>
                      <p><b>{{ $koor->nama }}</b><small>Koordinator</small></p>
                    </div>
                  @endif
                  @php($anggota = $orang->reject(fn ($p) => $koor && $p->is($koor)))
                  @if ($anggota->isNotEmpty())
                    <p class="biro-label">Anggota</p>
                    <ul class="biro-anggota">
                      @foreach ($anggota as $p)
                        <li>{{ $p->nama }}@if ($p->jabatan !== 'Anggota') <small>{{ $p->jabatan }}</small>@endif</li>
                      @endforeach
                    </ul>
                  @endif
                </article>
              @endforeach
            </div>
          @else
            @foreach ($grup as $namaGrup => $orang)
              <div class="org-tier">
                @if ($grup->count() > 1 || $nama !== 'Badan Pengurus Harian')<h3 class="org-tier-title">{{ $namaGrup }}</h3>@endif
                {{-- Kepala kelompok di baris atas: Ketua, atau orang pertama bila sisanya para wakilnya (Sekretaris, Bendahara). --}}
                @php($sisaWakil = $orang->count() > 1 && $orang->slice(1)->every(fn ($p) => str_starts_with($p->jabatan, 'Wakil')))
                @php($utama = $orang->filter(fn ($p, $i) => $p->jabatan === 'Ketua' || ($i === $orang->keys()->first() && $sisaWakil)))
                @if ($utama->isNotEmpty())
                  <div class="org-row">
                    @foreach ($utama as $p)
                      <div @class(['org-card', 'utama' => $p->jabatan === 'Ketua', 'kepala' => $p->jabatan !== 'Ketua'])>
                        <span class="org-av">@if ($p->gambarUrl())<img src="{{ $p->gambarUrl() }}" alt="" width="96" height="96" loading="lazy">@else{{ $p->inisial() }}@endif</span>
                        <b>{{ $p->nama }}</b><small>{{ $p->jabatan }}</small>
                      </div>
                    @endforeach
                  </div>
                @endif
                <div class="org-row">
                  @foreach ($orang->diff($utama) as $p)
                    <div class="org-card">
                      <span class="org-av">@if ($p->gambarUrl())<img src="{{ $p->gambarUrl() }}" alt="" width="72" height="72" loading="lazy">@else{{ $p->inisial() }}@endif</span>
                      <b>{{ $p->nama }}</b><small>{{ $p->jabatan }}</small>
                    </div>
                  @endforeach
                </div>
              </div>
            @endforeach
          @endif
        </section>
      @endforeach
    @endif
  </div>
</section>
@endsection
