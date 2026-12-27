@extends('layouts.app', ['title' => 'Formulir Data Kader'])

@php
  $tahunIni = (int) date('Y');
  // Satu baris isian: [nama, label, jenis, wajib, petunjuk, atribut tambahan].
  $kelompok = [
      ['judul' => 'Data diri', 'isian' => [
          ['nama', 'Nama lengkap', 'text', true, null, ['autocomplete' => 'name', 'maxlength' => 255]],
          ['tempat_lahir', 'Tempat lahir', 'text', true, 'Kota atau kabupaten tempat Anda lahir.', ['maxlength' => 100]],
          ['tanggal_lahir', 'Tanggal lahir', 'date', true, null, ['autocomplete' => 'bday', 'max' => now()->subDay()->format('Y-m-d'), 'min' => '1940-01-02']],
      ]],
      ['judul' => 'Alamat', 'alamat' => true],
      ['judul' => 'Kaderisasi', 'isian' => [
          ['komisariat', 'Asal komisariat', 'select', true, null, ['pilihan' => $komisariat]],
          ['rayon', 'Asal rayon', 'select', true, null, ['pilihan' => $rayon]],
          ['jenjang', 'Jenjang kaderisasi', 'select', true, 'Jenjang terakhir yang sudah Anda ikuti.', ['pilihan' => $jenjang]],
          ['tahun_mapaba', 'Tahun MAPABA', 'select', true, null, ['pilihan' => range($tahunIni, 1990)]],
      ]],
      ['judul' => 'Kontak', 'isian' => [
          ['no_wa', 'Nomor WhatsApp', 'tel', true, 'Contoh: 0852 1234 5678.', ['autocomplete' => 'tel', 'inputmode' => 'tel', 'maxlength' => 20]],
          ['sosmed', 'Media sosial', 'text', true, 'Akun yang aktif, misalnya Instagram @namaanda.', ['maxlength' => 255]],
      ]],
      ['judul' => 'Tentang Anda', 'keterangan' => 'Boleh dikosongkan.', 'isian' => [
          ['hobi', 'Hobi', 'text', false, null, ['maxlength' => 255]],
          ['minat_bakat', 'Minat/bakat', 'text', false, null, ['maxlength' => 255]],
          ['motto', 'Motto', 'text', false, null, ['maxlength' => 255]],
      ]],
  ];
@endphp

@section('content')
<x-page-head halaman="isi_kader" crumb="Formulir Data Kader" />

<section class="section">
  <div class="container isi-kader">
    @if (session('terkirim'))
      <div class="isi-kader-selesai" role="status" tabindex="-1" id="selesai">
        <span class="isi-kader-centang" aria-hidden="true"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
        <h2>Terima kasih{{ is_string(session('terkirim')) ? ', ' . session('terkirim') : '' }}</h2>
        <p>Data Anda sudah terkirim dan sedang menunggu diperiksa pengurus. Setelah disetujui, data Anda masuk ke database kader PC PMII Kota Parepare.</p>
        <a class="btn btn-blue" href="{{ route('isi-kader') }}">Isi data kader lain</a>
      </div>
    @else
      <form class="isi-kader-form" method="POST" action="{{ route('isi-kader.simpan') }}" data-isi-kader>
        @csrf
        {{-- Kolom jebakan robot spam: disembunyikan dari pengunjung dan pembaca layar. --}}
        <div class="jebakan" aria-hidden="true"><label>Situs web <input type="text" name="situs_web" tabindex="-1" autocomplete="off"></label></div>

        @if ($errors->any())
          <div class="isi-kader-galat" role="alert" tabindex="-1" id="ringkasan-galat">
            <strong>Ada {{ $errors->count() }} isian yang perlu diperbaiki.</strong> Periksa kolom bertanda merah di bawah.
          </div>
        @endif

        @foreach ($kelompok as $k)
          <fieldset class="isi-kader-kelompok">
            <legend>{{ $k['judul'] }} @if (!empty($k['keterangan']))<small>{{ $k['keterangan'] }}</small>@endif</legend>
            @if (!empty($k['alamat']))
              @include('partials.isian-wilayah', ['kode' => null, 'wajib' => true])
              <div class="f-row isi-kader-penuh">
                <label for="f-jalan">Nama jalan <span class="req" aria-hidden="true">*</span></label>
                <input id="f-jalan" type="text" name="jalan" value="{{ old('jalan') }}" required maxlength="255" autocomplete="street-address"
                       @if ($errors->has('jalan')) aria-invalid="true" aria-describedby="g-jalan" @else aria-describedby="p-jalan" @endif>
                @if ($errors->has('jalan'))<p class="f-err" id="g-jalan">{{ $errors->first('jalan') }}</p>@else<p class="f-help" id="p-jalan">Nama jalan, nomor rumah, RT/RW atau lorong.</p>@endif
              </div>
            @else
              <div class="isi-kader-grid">
                @foreach ($k['isian'] as [$nama, $label, $jenis, $wajib, $petunjuk, $atr])
                  <div class="f-row">
                    <label for="f-{{ $nama }}">{{ $label }} @if ($wajib)<span class="req" aria-hidden="true">*</span>@endif</label>
                    @if ($jenis === 'select')
                      <select id="f-{{ $nama }}" name="{{ $nama }}" @required($wajib)
                              @if ($errors->has($nama)) aria-invalid="true" aria-describedby="g-{{ $nama }}" @elseif ($petunjuk) aria-describedby="p-{{ $nama }}" @endif>
                        <option value="">Pilih {{ strtolower($label) }}</option>
                        @foreach ($atr['pilihan'] as $opsi)
                          <option value="{{ $opsi }}" @selected((string) old($nama) === (string) $opsi)>{{ $opsi }}</option>
                        @endforeach
                      </select>
                    @else
                      <input id="f-{{ $nama }}" type="{{ $jenis }}" name="{{ $nama }}" value="{{ old($nama) }}" @required($wajib)
                             @foreach ($atr as $a => $v) {{ $a }}="{{ $v }}" @endforeach
                             @if ($errors->has($nama)) aria-invalid="true" aria-describedby="g-{{ $nama }}" @elseif ($petunjuk) aria-describedby="p-{{ $nama }}" @endif>
                    @endif
                    @if ($errors->has($nama))<p class="f-err" id="g-{{ $nama }}">{{ $errors->first($nama) }}</p>@elseif ($petunjuk)<p class="f-help" id="p-{{ $nama }}">{{ $petunjuk }}</p>@endif
                  </div>
                @endforeach
              </div>
            @endif
          </fieldset>
        @endforeach

        <div class="isi-kader-kirim">
          <p class="f-help">Data hanya dipakai untuk administrasi kaderisasi PC PMII Kota Parepare dan tidak ditampilkan untuk umum. Kolom bertanda <span class="req">*</span> wajib diisi.</p>
          <button class="btn btn-blue" type="submit">Kirim data kader</button>
        </div>
      </form>
    @endif
  </div>
</section>
@endsection
