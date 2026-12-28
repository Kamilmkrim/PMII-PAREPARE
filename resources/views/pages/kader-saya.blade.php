@extends('layouts.app', ['title' => 'Data pribadi saya'])

@php
  $galatSandi = $errors->getBag('sandi');
@endphp

@section('content')
<x-page-head halaman="kader_saya" crumb="Data saya" :seed="260" />

<section class="section">
  <div class="container isi-kader saya">
    <section class="isi-kader-kelompok" aria-labelledby="saya-ringkas">
      <h2 id="saya-ringkas" class="saya-judul">Sahabat {{ $kader->nama }}</h2>
      <p class="f-help">Data ini diatur pengurus dan tidak bisa diubah sendiri. Hubungi rayon atau komisariat Anda bila ada yang keliru.</p>
      <dl class="saya-info">
        <div><dt>Status</dt><dd>Kader aktif, divalidasi</dd></div>
        <div><dt>Divalidasi oleh</dt><dd>{{ $kader->divalidasi_nama ?? '–' }}@if ($kader->divalidasi_pada), {{ $kader->divalidasi_pada->translatedFormat('d F Y') }}@endif</dd></div>
        <div><dt>Komisariat</dt><dd>{{ $kader->komisariat ?? '–' }}</dd></div>
        <div><dt>Rayon</dt><dd>{{ $kader->rayon ?? '–' }}</dd></div>
        <div><dt>Jenjang formal</dt><dd>{{ $kader->jenjang_formal ? implode(', ', $kader->jenjang_formal) : '–' }}</dd></div>
        <div><dt>Tahun MAPABA</dt><dd>{{ $kader->tahun_mapaba ?? '–' }}</dd></div>
        <div><dt>Email masuk</dt><dd>{{ $user->email }}</dd></div>
      </dl>
    </section>

    <form class="isi-kader-form" method="POST" action="{{ route('kader.saya.simpan') }}">
      @csrf @method('PUT')
      @if ($errors->default->any())
        <div class="isi-kader-galat" role="alert" tabindex="-1" id="ringkasan-galat"><strong>Ada {{ $errors->default->count() }} isian yang perlu diperbaiki.</strong> Periksa kolom bertanda merah di bawah.</div>
      @endif

      <fieldset class="isi-kader-kelompok">
        <legend>Data diri</legend>
        <div class="isi-kader-grid">
          @include('partials.isian-kader', ['nama' => 'nama', 'label' => 'Nama lengkap', 'jenis' => 'text', 'wajib' => true, 'nilai' => $kader->nama, 'atr' => ['autocomplete' => 'name', 'maxlength' => 255]])
          @include('partials.isian-kader', ['nama' => 'tempat_lahir', 'label' => 'Tempat lahir', 'jenis' => 'text', 'wajib' => true, 'nilai' => $kader->tempat_lahir, 'atr' => ['maxlength' => 100]])
          @include('partials.isian-kader', ['nama' => 'tanggal_lahir', 'label' => 'Tanggal lahir', 'jenis' => 'date', 'wajib' => true, 'nilai' => $kader->tanggal_lahir?->format('Y-m-d'), 'atr' => ['max' => now()->subDay()->format('Y-m-d'), 'min' => '1940-01-02']])
        </div>
      </fieldset>

      <fieldset class="isi-kader-kelompok">
        <legend>Alamat</legend>
        @include('partials.isian-wilayah', ['kode' => $kader->kode_wilayah, 'wajib' => true])
        @include('partials.isian-kader', ['nama' => 'jalan', 'label' => 'Nama jalan', 'jenis' => 'text', 'wajib' => true, 'nilai' => $kader->jalan, 'kelas' => 'isi-kader-penuh', 'petunjuk' => 'Nama jalan, nomor rumah, RT/RW atau lorong.', 'atr' => ['maxlength' => 255]])
      </fieldset>

      <fieldset class="isi-kader-kelompok">
        <legend>Kontak dan kaderisasi informal</legend>
        <div class="isi-kader-grid">
          @include('partials.isian-kader', ['nama' => 'no_wa', 'label' => 'Nomor WhatsApp', 'jenis' => 'tel', 'wajib' => true, 'nilai' => $kader->no_wa, 'petunjuk' => 'Contoh: 0852 1234 5678.', 'atr' => ['inputmode' => 'tel', 'maxlength' => 20]])
          @include('partials.isian-kader', ['nama' => 'sosmed', 'label' => 'Media sosial', 'jenis' => 'text', 'wajib' => true, 'nilai' => $kader->sosmed, 'atr' => ['maxlength' => 255]])
          @include('partials.isian-kader', ['nama' => 'jenjang_informal', 'label' => 'Kaderisasi informal', 'jenis' => 'text', 'wajib' => false, 'kelas' => 'isi-kader-penuh', 'nilai' => implode(', ', $kader->jenjang_informal ?? []), 'petunjuk' => 'Pisahkan dengan koma, misalnya: Sekolah Islam Gender, Pelatihan Jurnalistik.', 'atr' => ['maxlength' => 1000]])
        </div>
      </fieldset>

      <fieldset class="isi-kader-kelompok">
        <legend>Tentang Anda <small>Boleh dikosongkan.</small></legend>
        <div class="isi-kader-grid">
          @include('partials.isian-kader', ['nama' => 'hobi', 'label' => 'Hobi', 'jenis' => 'text', 'wajib' => false, 'nilai' => $kader->hobi, 'atr' => ['maxlength' => 255]])
          @include('partials.isian-kader', ['nama' => 'minat_bakat', 'label' => 'Minat/bakat', 'jenis' => 'text', 'wajib' => false, 'nilai' => $kader->minat_bakat, 'atr' => ['maxlength' => 255]])
          @include('partials.isian-kader', ['nama' => 'motto', 'label' => 'Motto', 'jenis' => 'text', 'wajib' => false, 'nilai' => $kader->motto, 'atr' => ['maxlength' => 255]])
        </div>
      </fieldset>

      <div class="isi-kader-kirim"><p class="f-help">Perubahan langsung tersimpan di database PC PMII Kota Parepare.</p><button class="btn btn-blue" type="submit">Simpan data</button></div>
    </form>

    <form class="isi-kader-kelompok" method="POST" action="{{ route('kader.saya.sandi') }}" id="ganti-sandi" aria-labelledby="judul-sandi">
      @csrf @method('PUT')
      <h2 id="judul-sandi" class="saya-judul">Ganti sandi</h2>
      @if ($galatSandi->any())<p class="f-err" role="alert">{{ $galatSandi->first() }}</p>@endif
      <div class="isi-kader-grid">
        <div class="f-row isi-kader-penuh"><label for="f-lama">Sandi saat ini <span class="req" aria-hidden="true">*</span></label><input id="f-lama" type="password" name="password_lama" required autocomplete="current-password" @if ($galatSandi->has('password_lama')) aria-invalid="true" @endif></div>
        <div class="f-row"><label for="f-baru">Sandi baru <span class="req" aria-hidden="true">*</span></label><input id="f-baru" type="password" name="password" required minlength="8" autocomplete="new-password" @if ($galatSandi->has('password')) aria-invalid="true" @endif><p class="f-help">Minimal 8 karakter.</p></div>
        <div class="f-row"><label for="f-baru2">Ulangi sandi baru <span class="req" aria-hidden="true">*</span></label><input id="f-baru2" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"></div>
      </div>
      <div class="isi-kader-kirim"><span></span><button class="btn btn-ghost" type="submit">Ganti sandi</button></div>
    </form>
  </div>
</section>
@endsection
