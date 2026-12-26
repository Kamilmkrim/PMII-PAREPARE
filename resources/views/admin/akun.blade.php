@extends('layouts.admin', ['title' => 'Akun saya'])

@section('content')
<div class="adm-head">
  <div>
    <h1>Akun saya</h1>
    <p>Ganti nama, email masuk, atau password akun admin.</p>
  </div>
</div>

<form class="panel admin-form" method="POST" action="{{ route('admin.akun.update') }}">
  @csrf
  @method('PUT')

  @if ($errors->any())
    <div class="alert" role="alert">Periksa lagi isian yang ditandai merah.</div>
  @endif
  @if ($user->email === 'admin@contoh.test')
    <div class="alert" role="alert">Akun ini masih memakai email dan password bawaan yang tertulis di dokumentasi publik. Ganti keduanya sekarang.</div>
  @endif

  @foreach ([
      ['name', 'Nama', 'text', $user->name, 'name', null],
      ['email', 'Email untuk masuk', 'email', $user->email, 'username', null],
      ['password', 'Password baru', 'password', '', 'new-password', 'Minimal 8 karakter. Kosongkan bila tidak ingin mengganti password.'],
      ['password_confirmation', 'Ulangi password baru', 'password', '', 'new-password', null],
      ['password_lama', 'Password saat ini', 'password', '', 'current-password', 'Wajib diisi untuk menyimpan perubahan apa pun.'],
  ] as [$name, $label, $type, $nilai, $auto, $help])
    @php($err = $errors->first($name))
    <div class="f-row">
      <label for="f-{{ $name }}">{{ $label }} @if (in_array($name, ['name', 'email', 'password_lama']))<span class="req" aria-hidden="true">*</span>@endif</label>
      <input id="f-{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($name, $nilai) }}" autocomplete="{{ $auto }}"
             @required(in_array($name, ['name', 'email', 'password_lama'])) @if($err) aria-invalid="true" @endif>
      @if ($err)<p class="f-err">{{ $err }}</p>@elseif ($help)<p class="f-help">{{ $help }}</p>@endif
    </div>
  @endforeach

  <div class="btns">
    <button class="btn btn-blue" type="submit">Simpan perubahan</button>
    <a class="btn btn-ghost" href="{{ route('admin.dashboard') }}">Batal</a>
  </div>
</form>
@endsection
