@extends('layouts.app', ['title' => 'Masuk'])

@section('content')
@php
  $lg = config('organisasi.login');
  $fotoAdmin = !empty($lg['gambar']) ? \Illuminate\Support\Facades\Storage::disk('public')->url($lg['gambar']) : null;
@endphp
<section class="login-wrap">
  @if ($fotoAdmin)
    <div class="login-art"><x-foto kind="crowd" :seed="77" :src="$fotoAdmin" :eager="true" />
      <div class="cap"><b>{{ $lg['gambar_judul'] }}</b>{{ $lg['gambar_teks'] }}</div>
    </div>
  @else
    {{-- Bawaan: logo PC PMII Kota Parepare. Latar hitam menyatu dengan latar gambar. --}}
    <div class="login-art login-logo">
      <div class="login-logo-pusat">
        <span class="login-logo-gerak" style="--logo: url('{{ asset('ikon/logo-pmii-lebar.webp') }}')">
          <img src="{{ asset('ikon/logo-pmii-lebar.webp') }}" width="1274" height="462" alt="Logo PC PMII Kota Parepare" fetchpriority="high">
        </span>
      </div>
      <div class="cap"><b>{{ $lg['gambar_judul'] }}</b>{{ $lg['gambar_teks'] }}</div>
    </div>
  @endif
  <div class="login-side">
    <div class="login-card">
      @include('partials.logo')
      <h2>{{ $lg['judul'] }}</h2>
      <p>{{ $lg['teks'] }}</p>
      <form class="form" method="POST" action="{{ route('login.store') }}" novalidate>
        @csrf
        @if ($errors->any())
          <div class="alert" role="alert">{{ $errors->first() }}</div>
        @endif
        <label>Email
          <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="username" required @if($errors->has('email')) aria-invalid="true" @endif>
        </label>
        <div class="sandi-baris">
        <label for="password">Password</label>
        <div class="sandi">
          <input id="password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required @if($errors->has('password')) aria-invalid="true" @endif>
          <button type="button" class="sandi-lihat" data-lihat-sandi="password" aria-label="Tampilkan password" aria-pressed="false" aria-controls="password">
            <svg class="mata-buka" width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="2"/></svg>
            <svg class="mata-tutup" width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 5.1A10.6 10.6 0 0 1 12 5c6.4 0 10 7 10 7a17.6 17.6 0 0 1-3.2 4.1M6.6 6.6C3.7 8.4 2 12 2 12s3.6 7 10 7a9.8 9.8 0 0 0 5.4-1.6M9.9 9.9a3 3 0 0 0 4.2 4.2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          </button>
        </div>
        </div>
        <div class="row">
          <label><input type="checkbox" name="ingat" value="1"> Ingat saya</label>
          <button type="button" class="linkbtn" data-dialog="dlg-lupa" aria-haspopup="dialog">Lupa password?</button>
        </div>
        <button class="btn btn-blue" type="submit">Masuk</button>
      </form>
      <a class="back-link" href="{{ route('beranda') }}">← Kembali ke beranda</a>
    </div>
  </div>
</section>

<template id="dlg-lupa">
  <div class="lupa">
    <h3>{{ $lg['lupa_judul'] }}</h3>
    <p>{{ $lg['lupa_teks'] }}</p>
    <p class="lupa-biro">{{ $lg['lupa_biro'] }}</p>
    @if ($biro->isNotEmpty())
      <ul class="lupa-orang">
        @foreach ($biro as $p)
          <li>
            <span class="org-av xs">@if ($p->gambarUrl())<img src="{{ $p->gambarUrl() }}" alt="">@else{{ $p->inisial() }}@endif</span>
            <span><b>{{ $p->nama }}</b><small>{{ $p->jabatan }}</small></span>
          </li>
        @endforeach
      </ul>
    @endif
  </div>
</template>
@endsection
