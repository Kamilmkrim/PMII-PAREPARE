{{-- Isian jenjang kaderisasi: formal (centang, boleh lebih dari satu) dan/atau informal (ditulis sendiri, bisa ditambah).
     Parameter: $jenjang (daftar jenjang formal), $awalFormal dan $awalInformal (nilai tersimpan, untuk halaman ubah data).
     Perilaku tampil/sembunyi dan tombol tambah/hapus ada di app.js (form[data-isi-kader]). --}}
@php
  $adaOld = session()->hasOldInput();
  $awalFormal = (array) ($awalFormal ?? []);
  $awalInformal = (array) ($awalInformal ?? []);
  $pakaiFormal = $adaOld ? (bool) old('jenis_formal') : ! empty($awalFormal);
  $pakaiInformal = $adaOld ? (bool) old('jenis_informal') : ! empty($awalInformal);
  $formalDipilih = $adaOld ? (array) old('jenjang_formal', []) : $awalFormal;
  $informal = array_values(array_filter($adaOld ? (array) old('jenjang_informal', []) : $awalInformal, fn ($v) => $v !== null)) ?: [''];
  $kepanjangan = ['MAPABA' => 'Masa Penerimaan Anggota Baru', 'PKD' => 'Pelatihan Kader Dasar', 'PKL' => 'Pelatihan Kader Lanjut', 'PKN' => 'Pelatihan Kader Nasional'];
  $galatJenis = $errors->first('jenis_formal') ?: $errors->first('jenjang_formal') ?: $errors->first('jenjang_formal.*') ?: $errors->first('jenjang_informal') ?: $errors->first('jenjang_informal.*');
@endphp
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
