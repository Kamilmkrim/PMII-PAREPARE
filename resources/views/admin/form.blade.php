@extends('layouts.admin', ['title' => ($item->exists ? 'Ubah ' : 'Tambah ') . $r['singular']])

@section('content')
<div class="adm-head">
  <div>
    <a class="back" href="{{ route('admin.index', [$resource] + $daftar) }}">← Kembali ke daftar {{ strtolower($r['label']) }}</a>
    <h1>{{ $item->exists ? 'Ubah' : 'Tambah' }} {{ $r['singular'] }}</h1>
  </div>
</div>

@if ($item->exists && $item instanceof \App\Models\Kader && $item->keanggotaan === 'kader' && $item->status === 'aktif')
  {{-- Akun login kader: dibuat otomatis setelah divalidasi. Sandi awal bisa disalin sampai kader menggantinya sendiri. --}}
  <section class="panel akun-kader" id="akun-kader" aria-labelledby="akun-kader-judul">
    <div class="panel-head"><h2 id="akun-kader-judul">Akun login kader</h2></div>
    @if ($item->akun)
      <div class="akun-kader-baris">
        <span class="akun-kader-label">Email</span>
        <code>{{ $item->akun->email }}</code>
        <button class="btn btn-ghost btn-sm" type="button" data-copy="{{ $item->akun->email }}" data-copy-pesan="Email disalin">Salin email</button>
      </div>
      <div class="akun-kader-baris">
        <span class="akun-kader-label">Sandi</span>
        @if ($item->sandi_awal)
          <code>{{ $item->sandi_awal }}</code>
          <button class="btn btn-ghost btn-sm" type="button" data-copy="{{ $item->sandi_awal }}" data-copy-pesan="Sandi disalin">Salin sandi</button>
        @else
          <span class="akun-kader-ket">Sudah diganti oleh kader sendiri.</span>
        @endif
      </div>
      <div class="akun-kader-aksi">
        <button class="btn btn-blue btn-sm" type="button" data-copy="Akun Data Kader PMII Kota Parepare&#10;Masuk: {{ route('login') }}&#10;Email: {{ $item->akun->email }}@if ($item->sandi_awal)&#10;Sandi: {{ $item->sandi_awal }}@endif" data-copy-pesan="Email dan sandi disalin, siap dikirim ke kader">Salin semua untuk dikirim</button>
        <form method="POST" action="{{ route('admin.sandi-kader', [$resource, $item->id]) }}" data-confirm="Buat sandi baru untuk {{ $item->nama }}? Sandi lama langsung tidak berlaku." data-confirm-judul="Atur ulang sandi?" data-confirm-ok="Ya, buat sandi baru">
          @csrf @method('PATCH')
          @foreach ($daftar as $kunci => $nilaiDaftar)<input type="hidden" name="{{ in_array($kunci, ['komisariat', 'rayon', 'status'], true) ? 'saring_' . $kunci : $kunci }}" value="{{ $nilaiDaftar }}">@endforeach
          <button class="btn btn-ghost btn-sm" type="submit">Buat sandi baru</button>
        </form>
      </div>
      <p class="f-help">Kader masuk lewat halaman Log in, lalu bisa melihat Data Kader dan mengubah data pribadinya sendiri.</p>
    @else
      <p class="panel-empty">Akun belum dibuat.</p>
      <form method="POST" action="{{ route('admin.sandi-kader', [$resource, $item->id]) }}">
        @csrf @method('PATCH')
        <button class="btn btn-blue btn-sm" type="submit">Buat akun kader</button>
      </form>
    @endif
  </section>
@endif

<form class="panel admin-form" method="POST" enctype="multipart/form-data"
      action="{{ $item->exists ? route('admin.update', [$resource, $item->id]) : route('admin.store', $resource) }}">
  @csrf
  @foreach ($daftar as $kunci => $nilaiDaftar)<input type="hidden" name="{{ in_array($kunci, ['komisariat', 'rayon', 'status'], true) ? 'saring_' . $kunci : $kunci }}" value="{{ $nilaiDaftar }}">@endforeach
  @if ($item->exists) @method('PUT') @endif

  @if ($errors->any())
    <div class="alert" role="alert">Periksa lagi isian yang ditandai merah.</div>
  @endif
  @if ($item->exists && $item instanceof \App\Models\Kader && $item->keanggotaan === 'kader')
    {{-- Jejak validasi: siapa yang menyetujui data ini dan kapan. --}}
    <p class="jejak-validasi">
      @if ($item->divalidasi_nama)
        Divalidasi oleh <b>{{ $item->divalidasi_nama }}</b> pada {{ $item->divalidasi_pada?->translatedFormat('d F Y, H.i') }}. Status validasi sudah terkunci dan tidak bisa diubah lagi.
      @elseif ($item->status === 'aktif')
        Status sudah aktif dan terkunci.
      @else
        Belum divalidasi. Ubah status ke Aktif (atau tekan Setujui di daftar) untuk memvalidasi atas nama Anda.
      @endif
    </p>
  @endif

  @foreach ($r['fields'] as $name => $f)
    {{-- Isian fokus (posisi potongan) tidak punya baris sendiri: diatur lewat pratinjau di isian fotonya. --}}
    @continue($f['type'] === 'fokus')
    @if ($f['type'] === 'wilayah')
      {{-- Alamat bertingkat (provinsi sampai kelurahan/desa), sama dengan formulir data kader publik. --}}
      <fieldset class="f-wilayah">
        <legend>{{ $f['label'] }}</legend>
        @include('partials.isian-wilayah', ['kode' => $item->{$name}, 'wajib' => false])
      </fieldset>
      @continue
    @endif
    @php
      $raw = $item->{$name};
      $nilai = match ($f['type']) {
          'tags' => old($name, is_array($raw) ? implode(', ', $raw) : ''),
          'paragraphs' => old($name, is_array($raw) ? implode("\n\n", $raw) : ''),
          'date' => old($name, $raw instanceof \Carbon\CarbonInterface ? $raw->format('Y-m-d') : $raw),
          'select' => old($name, is_bool($raw) ? (int) $raw : $raw),
          'image' => null,
          default => old($name, $raw),
      };
      $wajib = in_array('required', $f['rules'] ?? [], true);
      $err = $errors->first($name) ?: $errors->first($name . '.*');
      // Galeri: saat menambah, kolom foto menerima banyak foto sekaligus.
      $banyak = $f['type'] === 'image' && ! $item->exists && ($r['unggah_banyak'] ?? null) === $name;
      // Isian fokus yang terhubung ke foto ini (bila ada): foto di pratinjau bisa digeser untuk memilih bagian yang tampil.
      $fokusNama = $f['type'] === 'image' ? collect($r['fields'])->search(fn ($x) => $x['type'] === 'fokus' && ($x['untuk'] ?? null) === $name) : false;
      $fokusRasio = $fokusNama ? ($r['fields'][$fokusNama]['rasio'] ?? '1 / 1') : null;
      $fokusNilai = $fokusNama ? old($fokusNama, $item->{$fokusNama}) : null;
      $fokusNilai = is_string($fokusNilai) && preg_match('/^\d{1,3}(\.\d)?% \d{1,3}(\.\d)?%$/', $fokusNilai) ? $fokusNilai : '50% 50%';
    @endphp
    <div class="f-row" @if (!empty($f['sembunyi_bila'])) data-sembunyi-bila="f-{{ $f['sembunyi_bila'] }}" @endif>
      <label for="f-{{ $name }}">{{ $banyak ? 'Foto (bisa lebih dari satu)' : $f['label'] }} @if ($wajib)<span class="req" aria-hidden="true">*</span>@endif</label>

      @switch ($f['type'])
        @case('textarea')
        @case('paragraphs')
          <textarea id="f-{{ $name }}" name="{{ $name }}" rows="{{ $f['rows'] ?? 4 }}" @required($wajib) @if($err) aria-invalid="true" @endif>{{ $nilai }}</textarea>
          @break
        @case('select')
          <select id="f-{{ $name }}" name="{{ $name }}" @required($wajib) @if($err) aria-invalid="true" @endif
                  @if (!empty($f['ikut'])) data-ikut="f-{{ $f['ikut'] }}" data-peta="{{ json_encode($f['peta'], JSON_UNESCAPED_UNICODE) }}" data-wajib="0" data-teks-induk="Pilih {{ strtolower($r['fields'][$f['ikut']]['label'] ?? '') }} dulu" data-teks-kosong="Belum ada {{ strtolower($f['label']) }} untuk pilihan ini" @endif>
            <option value="">{{ isset($f['bawaan']) ? 'Otomatis' : 'Pilih ' . strtolower($f['label']) }}</option>
            @foreach ($f['options'] as $val => $teks)
              <option value="{{ $val }}" @selected((string) $nilai === (string) $val)>{{ $teks }}</option>
            @endforeach
          </select>
          @break
        @case('centang')
          {{-- Pilihan ganda (misalnya jenjang formal kader): boleh lebih dari satu. --}}
          <div class="f-centang" role="group" aria-label="{{ $f['label'] }}">
            @foreach ($f['options'] as $val => $teks)
              <label class="f-check"><input type="checkbox" name="{{ $name }}[]" value="{{ $val }}" @checked(in_array((string) $val, array_map('strval', (array) $nilai), true))> {{ $teks }}</label>
            @endforeach
          </div>
          @break
        @case('image')
          @if ($item->exists && $item->gambarUrl() && $fokusNama)
            <div class="f-preview">
              <div class="f-fokus" data-fokus-geser tabindex="0" style="--rasio: {{ $fokusRasio }}" role="group"
                   aria-label="Gambar saat ini. Geser foto, atau tekan tombol panah, untuk memilih bagian yang tampil di galeri.">
                <img src="{{ $item->gambarUrl() }}" alt="" draggable="false" style="object-position: {{ $fokusNilai }}">
                <input type="hidden" name="{{ $fokusNama }}" value="{{ $fokusNilai }}">
              </div>
              <label class="f-check"><input type="checkbox" name="hapus_{{ $name }}" value="1"> Hapus gambar ini</label>
            </div>
          @elseif ($item->exists && $item->gambarUrl())
            <div class="f-preview">
              <img src="{{ $item->gambarUrl() }}" alt="Gambar saat ini">
              <label class="f-check"><input type="checkbox" name="hapus_{{ $name }}" value="1"> Hapus gambar ini</label>
            </div>
          @endif
          @php
            $batas = \App\Http\Controllers\AdminController::batasUnggah();
          @endphp
          <input id="f-{{ $name }}" type="file" name="{{ $banyak ? $name . '[]' : $name }}" accept="image/jpeg,image/png,image/webp"
                 @if ($fokusNama) data-fokus="{{ $fokusNama }}" data-fokus-rasio="{{ $fokusRasio }}" @endif
                 @if ($banyak) multiple data-maks-jumlah="{{ $batas['jumlah'] }}" data-maks-total="{{ $batas['total'] }}" data-satuan="{{ $r['singular'] }}" @endif
                 data-kompres data-sisi="{{ $f['sisi'] ?? \App\Support\KompresGambar::SISI }}" aria-describedby="kompres-{{ $name }}" @if($err) aria-invalid="true" @endif>
          <p class="f-kompres" id="kompres-{{ $name }}" role="status" aria-live="polite" hidden></p>
          {{-- Pratinjau foto yang dipilih, diisi app.js sebelum disimpan. --}}
          <ul class="f-pratinjau" id="pratinjau-{{ $name }}" aria-label="Pratinjau foto yang dipilih" hidden></ul>
          @if ($fokusNama)
            <p class="f-help"><strong>Atur potongan:</strong> geser foto di dalam kotak pratinjau (atau klik lalu pakai tombol panah) untuk memilih bagian yang tampil di kisi galeri. Saat dibuka pengunjung, foto tetap tampil utuh.</p>
          @endif
          @if ($banyak)
            <p class="f-help">Pilih satu atau beberapa foto sekaligus (paling banyak {{ $batas['jumlah'] }}). Bisa memilih lagi untuk menambah. Keterangan dan kategori di atas dipakai untuk semua foto.</p>
          @endif
          @break
        @default
          <input id="f-{{ $name }}" name="{{ $name }}" value="{{ $nilai }}"
                 type="{{ ['date' => 'date', 'number' => 'number'][$f['type']] ?? 'text' }}"
                 @if (!empty($f['placeholder'])) placeholder="{{ $f['placeholder'] }}" @endif
                 @if (!empty($f['datalist'])) list="dl-{{ $name }}" @endif
                 @required($wajib) @if($err) aria-invalid="true" @endif>
          @if (!empty($f['datalist']))
            <datalist id="dl-{{ $name }}">@foreach ($datalist[$name] ?? [] as $o)<option value="{{ $o }}">@endforeach</datalist>
          @endif
      @endswitch

      @if ($err)<p class="f-err">{{ $err }}</p>@elseif (!empty($f['help']))<p class="f-help">{{ $f['help'] }}</p>@endif
      @if (!empty($f['pilihan']))
        <p class="f-help">Pilihan yang dibutuhkan belum ada? <a class="f-link" href="{{ route('admin.pilihan') }}#{{ $f['pilihan'] }}" target="_blank" rel="noopener">Atur daftar {{ strtolower($f['label']) }}</a> (terbuka di tab baru, lalu muat ulang halaman ini).</p>
      @endif
    </div>
  @endforeach

  <div class="btns form-bar">
    <button class="btn btn-blue" type="submit">Simpan {{ $r['singular'] }}</button>
    <a class="btn btn-ghost" href="{{ route('admin.index', [$resource] + $daftar) }}">Batal</a>
  </div>
</form>
@endsection
