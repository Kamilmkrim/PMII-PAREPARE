{{--
  Alamat bertingkat: Provinsi > Kabupaten/Kota > Kecamatan > Kelurahan/Desa (data lokal tabel wilayahs).
  Hanya kode kelurahan/desa (name="kode_wilayah") yang disimpan; nama keempat tingkat diisi server.
  Daftar yang sudah terpilih dirender di server (juga saat validasi gagal); app.js memuat daftar berikutnya saat pilihan berubah.
  Parameter: $kode (kode kelurahan/desa tersimpan), $wajib (bool).
--}}
@php
  $kodeAwal = old('kode_wilayah', $kode ?? null);
  $bagian = is_string($kodeAwal) && preg_match('/^\d{2}\.\d{2}\.\d{2}\.\d{4}$/', $kodeAwal) ? explode('.', $kodeAwal) : null;
  $terpilih = [
      old('wil_provinsi', $bagian ? $bagian[0] : null),
      old('wil_kabupaten', $bagian ? "$bagian[0].$bagian[1]" : null),
      old('wil_kecamatan', $bagian ? "$bagian[0].$bagian[1].$bagian[2]" : null),
      $kodeAwal,
  ];
  $tingkat = [
      ['nama' => 'wil_provinsi', 'label' => 'Provinsi', 'kosong' => 'Pilih provinsi'],
      ['nama' => 'wil_kabupaten', 'label' => 'Kabupaten/Kota', 'kosong' => 'Pilih kabupaten/kota'],
      ['nama' => 'wil_kecamatan', 'label' => 'Kecamatan', 'kosong' => 'Pilih kecamatan'],
      ['nama' => 'kode_wilayah', 'label' => 'Kelurahan/Desa', 'kosong' => 'Pilih kelurahan/desa'],
  ];
  foreach ($tingkat as $i => &$t) {
      $induk = $i === 0 ? null : $terpilih[$i - 1];
      $t['daftar'] = ($i === 0 || $induk)
          ? \App\Models\Wilayah::where('induk', $induk)->orderBy('nama')->get(['kode', 'nama'])
          : collect();
  }
  unset($t);
  $galat = $errors->first('kode_wilayah');
@endphp
<div class="wilayah" data-wilayah data-url="{{ route('isi-kader.wilayah') }}">
  @foreach ($tingkat as $i => $t)
    <div class="f-row">
      <label for="w-{{ $t['nama'] }}">{{ $t['label'] }} @if ($wajib)<span class="req" aria-hidden="true">*</span>@endif</label>
      <select id="w-{{ $t['nama'] }}" name="{{ $t['nama'] }}" data-tingkat="{{ $i }}" data-kosong="{{ $t['kosong'] }}"
              @required($wajib) @disabled($t['daftar']->isEmpty()) @if ($galat && $i === 3) aria-invalid="true" aria-describedby="w-galat" @endif>
        <option value="">{{ $t['daftar']->isEmpty() && $i > 0 ? 'Pilih ' . strtolower($tingkat[$i - 1]['label']) . ' dulu' : $t['kosong'] }}</option>
        @foreach ($t['daftar'] as $w)
          <option value="{{ $w->kode }}" @selected($terpilih[$i] === $w->kode)>{{ $w->nama }}</option>
        @endforeach
      </select>
    </div>
  @endforeach
  <p class="f-err wilayah-galat" id="w-galat" role="alert" @if (! $galat) hidden @endif>{{ $galat }}</p>
</div>
