@extends('layouts.app', ['title' => 'Masuk'])

@section('content')
<section class="login-wrap">
  @php($lg = config('organisasi.login'))
  <div class="login-art"><x-foto kind="crowd" :seed="77" :src="!empty($lg['gambar']) ? \Illuminate\Support\Facades\Storage::disk('public')->url($lg['gambar']) : null" :eager="true" />
    <div class="cap"><b>{{ $lg['gambar_judul'] }}</b>{{ $lg['gambar_teks'] }}</div>
  </div>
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
