@extends('layouts.admin', ['title' => 'Teks & gambar situs'])

@section('content')
<div class="adm-head">
  <div>
    <h1>Teks &amp; gambar situs</h1>
    <p>Ubah tulisan dan gambar di halaman situs tanpa menyentuh kode. Setiap bagian disimpan sendiri-sendiri.</p>
  </div>
  <a class="btn btn-outline btn-sm" href="{{ route('beranda') }}" target="_blank" rel="noopener">Lihat situs</a>
</div>

<nav class="pil-jump" aria-label="Lompat ke bagian">
  @foreach ($bagian as $id => $b)
    @php
      $n = collect(array_keys($b['fields']))->filter(fn ($k) => isset($diubah[$k]))->count();
    @endphp
    <a href="#{{ $id }}">{{ $b['judul'] }} @if ($n)<span class="adm-count" title="{{ $n }} isian sudah diubah">{{ $n }}</span>@endif</a>
  @endforeach
</nav>

<div class="teks-grid">
  @foreach ($bagian as $id => $b)
    @php
      $aktif = old('_bagian') === $id;
    @endphp
    <section class="panel pil teks-bagian" id="{{ $id }}" aria-labelledby="judul-{{ $id }}">
      <div class="panel-head">
        <h2 id="judul-{{ $id }}">{{ $b['judul'] }}</h2>
      </div>
      <p class="pil-help">{{ $b['keterangan'] }}</p>

      <form class="admin-form teks-form" method="POST" action="{{ route('admin.teks.update', $id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <input type="hidden" name="_bagian" value="{{ $id }}">
        @if ($aktif && $errors->any())
          <div class="alert" role="alert">Periksa lagi isian yang ditandai merah.</div>
        @endif

        @foreach ($b['fields'] as $kunci => $f)
          @php
            $nama = str_replace('.', '__', $kunci);
            $sekarang = config('organisasi.' . $kunci);
            $nilai = $aktif ? old($nama, $sekarang) : $sekarang;
            $err = $aktif ? $errors->first($nama) : null;
            $ubah = isset($diubah[$kunci]);
          @endphp
          <div class="f-row">
            <label for="t-{{ $nama }}">{{ $f['label'] }} @if ($ubah)<span class="teks-ubah">Diubah</span>@endif</label>

            @switch ($f['type'])
              @case('textarea')
                <textarea id="t-{{ $nama }}" name="{{ $nama }}" rows="3" @if($err) aria-invalid="true" @endif>{{ $nilai }}</textarea>
                @break
              @case('konten')
                <textarea id="t-{{ $nama }}" name="{{ $nama }}" rows="8" class="teks-konten" @if($err) aria-invalid="true" @endif>{{ $nilai }}</textarea>
                @break
              @case('image')
                @if ($sekarang)
                  <div class="f-preview">
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($sekarang) }}" alt="Gambar saat ini: {{ strtolower($f['label']) }}">
                    <label class="f-check"><input type="checkbox" name="hapus_{{ $nama }}" value="1"> Hapus, kembali ke bawaan</label>
                  </div>
                @endif
                <input id="t-{{ $nama }}" type="file" name="{{ $nama }}" accept="image/jpeg,image/png,image/webp"
                       data-kompres data-sisi="{{ $f['sisi'] ?? 1920 }}" aria-describedby="kompres-{{ $nama }}" @if($err) aria-invalid="true" @endif>
                <p class="f-kompres" id="kompres-{{ $nama }}" role="status" aria-live="polite" hidden></p>
                @break
              @default
                <input id="t-{{ $nama }}" name="{{ $nama }}" value="{{ $nilai }}"
                       type="{{ ['url' => 'url', 'email' => 'email'][$f['type']] ?? 'text' }}"
                       @if (!empty($f['max'])) maxlength="{{ $f['max'] }}" @endif
                       @if($err) aria-invalid="true" @endif>
            @endswitch

            @if ($err)<p class="f-err">{{ $err }}</p>@elseif (!empty($f['help']))<p class="f-help">{{ $f['help'] }}</p>@endif
          </div>
        @endforeach

        <div class="btns">
          <button class="btn btn-blue" type="submit">Simpan {{ strtolower($b['judul']) }}</button>
        </div>
      </form>

      <form class="teks-reset" method="POST" action="{{ route('admin.teks.reset', $id) }}" data-confirm="Kembalikan semua isian &quot;{{ $b['judul'] }}&quot; ke teks dan gambar bawaan?" data-confirm-judul="Kembalikan ke bawaan?" data-confirm-ok="Ya, kembalikan">
        @csrf @method('DELETE')
        <button class="linkbtn" type="submit">Kembalikan bagian ini ke bawaan</button>
      </form>
    </section>
  @endforeach
</div>
@endsection
