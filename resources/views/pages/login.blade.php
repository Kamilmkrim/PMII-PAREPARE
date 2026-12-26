@extends('layouts.app', ['title' => 'Masuk'])

@section('content')
@php
  $lg = config('organisasi.login');
  $fotoAdmin = !empty($lg['gambar']) ? \Illuminate\Support\Facades\Storage::disk('public')->url($lg['gambar']) : null;
  $wa = preg_replace('/^0/', '62', preg_replace('/\D/', '', (string) ($lg['lupa_wa'] ?: config('organisasi.kontak.telepon'))));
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
        <img src="{{ asset('ikon/logo-pmii-lebar.webp') }}" width="1274" height="462" alt="Logo PC PMII Kota Parepare" fetchpriority="high">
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
    @if ($wa)
      <a class="btn btn-wa" href="https://wa.me/{{ $wa }}?text={{ rawurlencode($lg['lupa_pesan']) }}" target="_blank" rel="noopener">
        <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8s-.4-.1-.6.1-.7.8-.8 1-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6a2.7 2.7 0 0 0 1.8-1.2 2.2 2.2 0 0 0 .1-1.2c0-.1-.2-.2-.4-.3Z"/></svg>
        Hubungi lewat WhatsApp
      </a>
    @endif
    <p class="lupa-catatan">Sebutkan email akun Anda di pesan. Pengurus akan membalas dengan password baru.</p>
  </div>
</template>
@endsection
