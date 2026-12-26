@extends('layouts.app', ['title' => 'Struktur Pengurus'])

@section('content')
<x-page-head crumb="Struktur Pengurus" title="Struktur Pengurus"
  text="Nama pengurus diambil dari profil resmi PC PMII Kota Parepare dan pemberitaan. Struktur lengkap masa khidmat 2026–2027 akan ditambahkan setelah diumumkan." :seed="47" />

<section class="section">
  <div class="container">
    @foreach ($grup as $nama => $anggota)
      <div class="group-title">{{ $nama }} <span>{{ $anggota->count() }} orang</span></div>
      <div class="grid-4">
        @foreach ($anggota as $p)
          <div class="card pt">
            <div class="avatar">@if ($p->gambarUrl())<img class="pimg" src="{{ $p->gambarUrl() }}" alt="{{ $p->nama }}" loading="lazy">@else<span class="inisial" aria-hidden="true">{{ collect(explode(' ', str_replace('.', '', $p->nama)))->filter()->take(2)->map(fn ($k) => mb_substr($k, 0, 1))->implode('') }}</span>@endif</div>
            <h4>{{ $p->nama }}</h4>
            <span class="role">{{ $p->jabatan }}</span>
            @if ($p->instagram)<small>{{ $p->instagram }}</small>@endif
          </div>
        @endforeach
      </div>
    @endforeach
  </div>
</section>
@endsection
