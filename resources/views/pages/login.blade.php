@extends('layouts.app', ['title' => 'Masuk'])

@section('content')
<section class="login-wrap">
  <div class="login-art"><x-foto kind="crowd" :seed="77" />
    <div class="cap"><b>Satu akun untuk seluruh layanan kader.</b>Data kader, perpustakaan, dan agenda dalam satu tempat.</div>
  </div>
  <div class="login-side">
    <div class="login-card">
      <div class="logo">{{ config('organisasi.inisial') }}</div>
      <h2>Masuk ke Akun Anda</h2>
      <p>Gunakan akun kader untuk mengakses layanan.</p>
      <form class="form" method="POST" action="{{ route('login.store') }}" novalidate>
        @csrf
        @if ($errors->any())
          <div class="alert" role="alert">{{ $errors->first() }}</div>
        @endif
        <label>Email
          <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="username" required @if($errors->has('email')) aria-invalid="true" @endif>
        </label>
        <label>Password
          <input type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required @if($errors->has('password')) aria-invalid="true" @endif>
        </label>
        <div class="row">
          <label><input type="checkbox" name="ingat" value="1"> Ingat saya</label>
          <button type="button" class="linkbtn" data-toast="Hubungi admin cabang untuk mengatur ulang password">Lupa password?</button>
        </div>
        <button class="btn btn-blue" type="submit">Masuk</button>
      </form>
      <a class="back-link" href="{{ route('beranda') }}">← Kembali ke beranda</a>
    </div>
  </div>
</section>
@endsection
