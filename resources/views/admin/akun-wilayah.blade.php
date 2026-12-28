@extends('layouts.admin', ['title' => 'Akun komisariat & rayon'])

@section('content')
<div class="adm-head">
  <div>
    <h1>Akun komisariat &amp; rayon</h1>
    <p>Satu akun login untuk setiap komisariat dan rayon. Akun ini hanya melihat menu Kader Aktif (wilayahnya sendiri) dan Galeri (foto unggahannya sendiri).</p>
  </div>
  <a class="btn btn-ghost" href="{{ route('admin.pilihan') }}#komisariat">Atur daftar komisariat &amp; rayon</a>
</div>

@php
  $kartu = function ($p) use ($akun) {
      return ['pilihan' => $p, 'user' => $akun[$p->id] ?? null];
  };
@endphp

@forelse ($komisariat as $k)
  <section class="panel akw" aria-labelledby="akw-{{ $k->id }}">
    <div class="panel-head"><h2 id="akw-{{ $k->id }}">{{ $k->nama }}</h2><span class="adm-count">{{ $k->anak->count() }} rayon</span></div>
    @include('admin.partials.kartu-akun', $kartu($k))
    @if ($k->anak->isNotEmpty())
      <div class="akw-anak">
        @foreach ($k->anak as $r)
          @include('admin.partials.kartu-akun', $kartu($r))
        @endforeach
      </div>
    @endif
  </section>
@empty
  <div class="panel panel-empty">
    <p>Belum ada komisariat. Tambahkan dulu di menu Kategori &amp; pilihan.</p>
    <a class="btn btn-blue btn-sm" href="{{ route('admin.pilihan') }}#komisariat">Tambah komisariat</a>
  </div>
@endforelse

@if ($rayonLepas->isNotEmpty())
  <section class="panel akw" aria-labelledby="akw-lepas">
    <div class="panel-head"><h2 id="akw-lepas">Rayon tanpa komisariat</h2></div>
    <p class="pil-peringatan">Rayon ini belum dipasangkan ke komisariat di menu Kategori &amp; pilihan. Akunnya tetap bisa dibuat, tapi pasangkan dulu supaya data kadernya tepat.</p>
    @foreach ($rayonLepas as $r)
      @include('admin.partials.kartu-akun', $kartu($r))
    @endforeach
  </section>
@endif

<section class="panel akw" aria-labelledby="akw-super">
  <div class="panel-head"><h2 id="akw-super">Super admin</h2><span class="adm-count">{{ $superAdmin->count() }}</span></div>
  <p class="pil-help">Mengelola semua menu. Nama, email, dan sandi super admin diubah lewat menu Akun saya.</p>
  @foreach ($superAdmin as $s)
    <div class="akw-kartu"><div class="akw-info"><b>{{ $s->name }}</b><small>{{ $s->email }}</small></div><span class="lencana lencana-aktif">Super admin</span></div>
  @endforeach
</section>
@endsection
