@extends('layouts.app', ['title' => 'Struktur Pengurus'])

@section('content')
<x-page-head crumb="Struktur Pengurus" title="Struktur Pengurus"
  text="Daftar pengurus {{ config('organisasi.cabang') }}, dikelompokkan menurut bidang kerja." :seed="47" />

<section class="section">
  <div class="container">
    @foreach ($grup as $nama => $anggota)
      <div class="group-title">{{ $nama }} <span>{{ $anggota->count() }} orang</span></div>
      <div class="grid-4">
        @foreach ($anggota as $p)
          <div class="card pt">
            <div class="avatar"><x-foto kind="portrait" :seed="300 + $p->id" :src="$p->gambarUrl()" :label="$p->nama" /></div>
            <h4>{{ $p->nama }}</h4>
            <span class="role">{{ $p->jabatan }}</span>
            <small>{{ $p->instagram ?? 'Instagram belum diisi' }}</small>
          </div>
        @endforeach
      </div>
    @endforeach
  </div>
</section>
@endsection
