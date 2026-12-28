@extends('layouts.app', ['title' => 'Formulir Data Kader'])

@php
  $tahunIni = (int) date('Y');
  $alumni = old('keanggotaan') === 'alumni';
  $pakaiFormal = (bool) old('jenis_formal');
  $pakaiInformal = (bool) old('jenis_informal');
  $formalDipilih = (array) old('jenjang_formal', []);
  $informal = array_values(array_filter((array) old('jenjang_informal', []), fn ($v) => $v !== null)) ?: [''];
  $kepanjangan = ['MAPABA' => 'Masa Penerimaan Anggota Baru', 'PKD' => 'Pelatihan Kader Dasar', 'PKL' => 'Pelatihan Kader Lanjut', 'PKN' => 'Pelatihan Kader Nasional'];
  $galatJenis = $errors->first('jenis_formal') ?: $errors->first('jenjang_formal') ?: $errors->first('jenjang_formal.*') ?: $errors->first('jenjang_informal') ?: $errors->first('jenjang_informal.*');
  $galatTahun = $errors->first('tahun_mapaba');
@endphp

@section('content')
<x-page-head halaman="isi_kader" crumb="Formulir Data Kader" />

<section class="section">
  <div class="container isi-kader">
    @if (session('terkirim'))
      <div class="isi-kader-selesai" role="status" tabindex="-1" id="selesai">
        <span class="isi-kader-centang" aria-hidden="true"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
        <h2>Terima Kasih Sahabat{{ is_string(session('terkirim')) ? ' ' . session('terkirim') : '' }}</h2>
        @if (session('terkirim_alumni'))
          <p>Data alumni Anda sudah tersimpan di database PC PMII Kota Parepare.</p>
        @else
          <p>Data Anda sudah terkirim dan sedang menunggu diperiksa pengurus. Setelah disetujui, data Anda masuk ke database PC PMII Kota Parepare.</p>
        @endif
        <a class="btn btn-blue" href="{{ route('isi-kader') }}">Isi data kader lain</a>
      </div>
    @else
      <form method="POST" action="{{ route('isi-kader.simpan') }}" data-isi-kader @class(['isi-kader-form', 'mode-alumni' => $alumni])>
        @csrf
        {{-- Kolom jebakan robot spam: disembunyikan dari pengunjung dan pembaca layar. --}}
        <div class="jebakan" aria-hidden="true"><label>Situs web <input type="text" name="situs_web" tabindex="-1" autocomplete="off"></label></div>

        @if ($errors->any())
          <div class="isi-kader-galat" role="alert" tabindex="-1" id="ringkasan-galat">
            <strong>Ada {{ $errors->count() }} isian yang perlu diperbaiki.</strong> Periksa kolom bertanda merah di bawah.
          </div>
        @endif

        <fieldset class="isi-kader-kelompok">
          <legend>Data diri</legend>
          <div class="isi-kader-grid">
            @include('partials.isian-kader', ['nama' => 'nama', 'label' => 'Nama lengkap', 'jenis' => 'text', 'wajib' => true, 'atr' => ['autocomplete' => 'name', 'maxlength' => 255]])
            @include('partials.isian-kader', ['nama' => 'keanggotaan', 'label' => 'Status', 'jenis' => 'select', 'wajib' => true, 'pilihan' => \App\Models\Kader::KEANGGOTAAN,
                'petunjuk' => 'Alumni cukup mengisi data diri, alamat, tahun MAPABA, dan nomor WhatsApp.', 'atr' => ['data-keanggotaan' => '']])
            @include('partials.isian-kader', ['nama' => 'tempat_lahir', 'label' => 'Tempat lahir', 'jenis' => 'text', 'wajib' => true, 'petunjuk' => 'Kota atau kabupaten tempat Anda lahir.', 'atr' => ['maxlength' => 100]])
            @include('partials.isian-kader', ['nama' => 'tanggal_lahir', 'label' => 'Tanggal lahir', 'jenis' => 'date', 'wajib' => true, 'atr' => ['autocomplete' => 'bday', 'max' => now()->subDay()->format('Y-m-d'), 'min' => '1940-01-02']])
          </div>
        </fieldset>

        <fieldset class="isi-kader-kelompok">
          <legend>Alamat</legend>
          @include('partials.isian-wilayah', ['kode' => null, 'wajib' => true])
          <div class="f-row isi-kader-penuh">
            <label for="f-jalan">Nama jalan <span class="req" aria-hidden="true">*</span></label>
            <input id="f-jalan" type="text" name="jalan" value="{{ old('jalan') }}" required maxlength="255" autocomplete="street-address"
                   @if ($errors->has('jalan')) aria-invalid="true" aria-describedby="g-jalan" @else aria-describedby="p-jalan" @endif>
            @if ($errors->has('jalan'))<p class="f-err" id="g-jalan">{{ $errors->first('jalan') }}</p>@else<p class="f-help" id="p-jalan">Nama jalan, nomor rumah, RT/RW atau lorong.</p>@endif
          </div>
        </fieldset>

        <fieldset class="isi-kader-kelompok">
          <legend>Kaderisasi</legend>
          <div class="isi-kader-grid">
            @include('partials.isian-kader', ['nama' => 'komisariat', 'label' => 'Asal komisariat', 'jenis' => 'select', 'wajib' => true, 'pilihan' => $komisariat, 'khusus' => true])
            {{-- Rayon mengikuti komisariat (lihat data-ikut di app.js). Tanpa JavaScript: rayon komisariat terpilih, atau semua rayon. --}}
            @include('partials.isian-kader', ['nama' => 'rayon', 'label' => 'Asal rayon', 'jenis' => 'select', 'wajib' => true, 'khusus' => true,
                'pilihan' => old('komisariat') ? ($petaRayon[old('komisariat')] ?? []) : collect($petaRayon)->flatten()->all(),
                'petunjuk' => 'Daftar rayon mengikuti komisariat yang dipilih.',
                'atr' => ['data-ikut' => 'f-komisariat', 'data-peta' => json_encode($petaRayon, JSON_UNESCAPED_UNICODE), 'data-wajib' => '1',
                          'data-teks-induk' => 'Pilih komisariat dulu', 'data-teks-kosong' => 'Komisariat ini belum punya rayon']])

            {{-- Jenjang kaderisasi: formal (jenjang resmi, boleh lebih dari satu) dan/atau informal (ditulis sendiri, boleh lebih dari satu). --}}
            <fieldset class="jenjang isi-kader-penuh" data-khusus-kader data-jenjang @if ($galatJenis) aria-describedby="g-jenjang" @endif>
              <legend>Jenjang kaderisasi <span class="req" aria-hidden="true">*</span></legend>
              <p class="f-help jenjang-petunjuk">Pilih formal, informal, atau keduanya.</p>
              <div class="jenjang-jenis">
                <label class="jenis-kartu">
                  <input type="checkbox" name="jenis_formal" value="1" data-jenis-pilih="formal" @checked($pakaiFormal)>
                  <span><b>Formal</b><small>Jenjang resmi: MAPABA, PKD, PKL, PKN</small></span>
                </label>
                <label class="jenis-kartu">
                  <input type="checkbox" name="jenis_informal" value="1" data-jenis-pilih="informal" @checked($pakaiInformal)>
                  <span><b>Informal</b><small>Pelatihan atau sekolah di luar jenjang resmi</small></span>
                </label>
              </div>

              <div class="jenjang-panel" data-jenis-panel="formal" @if (! $pakaiFormal) hidden @endif>
                <p class="jenjang-judul" id="j-formal">Jenjang formal yang sudah diikuti <small>Boleh lebih dari satu.</small></p>
                <div class="jenjang-centang" role="group" aria-labelledby="j-formal">
                  @foreach ($jenjang as $j)
                    <label class="centang-chip">
                      <input type="checkbox" name="jenjang_formal[]" value="{{ $j }}" @checked(in_array($j, $formalDipilih, true))>
                      <span><b>{{ $j }}</b>@if (isset($kepanjangan[$j]))<small>{{ $kepanjangan[$j] }}</small>@endif</span>
                    </label>
                  @endforeach
                </div>
              </div>

              <div class="jenjang-panel" data-jenis-panel="informal" @if (! $pakaiInformal) hidden @endif>
                <p class="jenjang-judul" id="j-informal">Kaderisasi informal yang sudah diikuti <small>Tambah sebanyak yang pernah diikuti.</small></p>
                <ul class="informal-daftar" data-informal-daftar aria-labelledby="j-informal">
                  @foreach ($informal as $i => $isi)
                    <li class="informal-baris">
                      <input type="text" name="jenjang_informal[]" value="{{ $isi }}" maxlength="100" placeholder="Contoh: Sekolah Islam Gender (SIG)" aria-label="Kaderisasi informal {{ $i + 1 }}">
                      <button class="informal-hapus" type="button" data-informal-hapus aria-label="Hapus kaderisasi informal {{ $i + 1 }}">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                      </button>
                    </li>
                  @endforeach
                </ul>
                <button class="btn btn-ghost btn-sm informal-tambah" type="button" data-informal-tambah>
                  <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                  Tambah kaderisasi informal
                </button>
              </div>
              @if ($galatJenis)<p class="f-err" id="g-jenjang">{{ $galatJenis }}</p>@endif
            </fieldset>

            {{-- Tahun MAPABA: kalender tahun yang dibuka dari tombol, bisa juga diketik langsung. --}}
            <div class="f-row" data-tahun-pilih data-min="1960" data-max="{{ $tahunIni }}">
              <label for="f-tahun_mapaba">Tahun MAPABA <span class="req" aria-hidden="true">*</span></label>
              <div class="tahun-kotak">
                <input id="f-tahun_mapaba" type="text" name="tahun_mapaba" value="{{ old('tahun_mapaba') }}" required inputmode="numeric" pattern="(19[6-9][0-9]|20[0-9]{2})" maxlength="4"
                       placeholder="Pilih tahun" autocomplete="off" @if ($galatTahun) aria-invalid="true" @endif aria-describedby="{{ $galatTahun ? 'g-tahun_mapaba' : 'p-tahun_mapaba' }}">
                <button class="tahun-tombol" type="button" data-tahun-buka aria-label="Buka kalender tahun MAPABA" aria-expanded="false" aria-controls="kal-tahun">
                  <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3.5" y="5" width="17" height="15" rx="2.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/></svg>
                </button>
                <div class="tahun-kalender" id="kal-tahun" role="dialog" aria-label="Pilih tahun MAPABA" hidden>
                  <div class="tahun-kepala">
                    <button type="button" data-tahun-geser="-1" aria-label="12 tahun sebelumnya"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg></button>
                    <span data-tahun-rentang aria-live="polite"></span>
                    <button type="button" data-tahun-geser="1" aria-label="12 tahun berikutnya"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg></button>
                  </div>
                  <div class="tahun-grid" data-tahun-grid></div>
                </div>
              </div>
              @if ($galatTahun)<p class="f-err" id="g-tahun_mapaba">{{ $galatTahun }}</p>@else<p class="f-help" id="p-tahun_mapaba">Tahun Anda mengikuti MAPABA.</p>@endif
            </div>
          </div>
        </fieldset>

        <fieldset class="isi-kader-kelompok">
          <legend>Kontak</legend>
          <div class="isi-kader-grid">
            @include('partials.isian-kader', ['nama' => 'no_wa', 'label' => 'Nomor WhatsApp', 'jenis' => 'tel', 'wajib' => true, 'petunjuk' => 'Contoh: 0852 1234 5678.', 'atr' => ['autocomplete' => 'tel', 'inputmode' => 'tel', 'maxlength' => 20]])
            @include('partials.isian-kader', ['nama' => 'sosmed', 'label' => 'Media sosial', 'jenis' => 'text', 'wajib' => true, 'petunjuk' => 'Akun yang aktif, misalnya Instagram @namaanda.', 'atr' => ['maxlength' => 255], 'khusus' => true])
          </div>
        </fieldset>

        <fieldset class="isi-kader-kelompok" data-khusus-kader>
          <legend>Tentang Anda <small>Boleh dikosongkan.</small></legend>
          <div class="isi-kader-grid">
            @include('partials.isian-kader', ['nama' => 'hobi', 'label' => 'Hobi', 'jenis' => 'text', 'wajib' => false, 'atr' => ['maxlength' => 255]])
            @include('partials.isian-kader', ['nama' => 'minat_bakat', 'label' => 'Minat/bakat', 'jenis' => 'text', 'wajib' => false, 'atr' => ['maxlength' => 255]])
            @include('partials.isian-kader', ['nama' => 'motto', 'label' => 'Motto', 'jenis' => 'text', 'wajib' => false, 'atr' => ['maxlength' => 255]])
          </div>
        </fieldset>

        <div class="isi-kader-kirim">
          <p class="f-help">Data hanya dipakai untuk administrasi kaderisasi PC PMII Kota Parepare dan tidak ditampilkan untuk umum. Kolom bertanda <span class="req">*</span> wajib diisi.</p>
          <button class="btn btn-blue" type="submit">Kirim data</button>
        </div>
      </form>
    @endif
  </div>
</section>
@endsection
