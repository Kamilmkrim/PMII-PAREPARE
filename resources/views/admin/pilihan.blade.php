@extends('layouts.admin', ['title' => 'Kategori & pilihan'])

@section('content')
<div class="adm-head">
  <div>
    <h1>Kategori &amp; pilihan</h1>
    <p>Atur isi daftar pilihan yang muncul di form admin dan di filter halaman publik.</p>
  </div>
</div>

<nav class="pil-jump" aria-label="Lompat ke daftar">
  @foreach ($kelompok as $jenis => $k)
    <a href="#{{ $jenis }}">{{ $k['label'] }} <span class="adm-count">{{ $k['item']->count() }}</span></a>
  @endforeach
</nav>

<div class="pil-grid">
  @foreach ($kelompok as $jenis => $k)
    <section class="panel pil" id="{{ $jenis }}" aria-labelledby="judul-{{ $jenis }}">
      <div class="panel-head">
        <h2 id="judul-{{ $jenis }}">{{ $k['label'] }}</h2>
        <a class="linkbtn" href="{{ route('admin.index', $k['menu']) }}">Buka data</a>
      </div>
      <p class="pil-help">Mengganti nama juga mengganti semua data yang memakainya. Pilihan yang masih dipakai tidak bisa dihapus.</p>

      @forelse ($k['item'] as $p)
        @php($dipakai = (int) ($k['pakai'][$p->nama] ?? 0))
        <div class="pil-row">
          <form class="pil-nama" method="POST" action="{{ route('admin.pilihan.update', $p) }}">
            @csrf @method('PUT')
            <input type="text" name="nama" value="{{ $p->nama }}" maxlength="100" required aria-label="Nama {{ strtolower($k['label']) }}: {{ $p->nama }}">
            <button class="btn btn-ghost btn-sm" type="submit">Simpan</button>
          </form>
          <span class="pil-pakai">{{ $dipakai ? $dipakai . ' data' : 'Belum dipakai' }}</span>
          <div class="pil-aksi">
            <form method="POST" action="{{ route('admin.pilihan.geser', $p) }}">
              @csrf <input type="hidden" name="arah" value="naik">
              <button class="pil-btn" type="submit" aria-label="Naikkan {{ $p->nama }}" @disabled($loop->first)>↑</button>
            </form>
            <form method="POST" action="{{ route('admin.pilihan.geser', $p) }}">
              @csrf <input type="hidden" name="arah" value="turun">
              <button class="pil-btn" type="submit" aria-label="Turunkan {{ $p->nama }}" @disabled($loop->last)>↓</button>
            </form>
            <form method="POST" action="{{ route('admin.pilihan.destroy', $p) }}" data-confirm="Hapus pilihan &quot;{{ $p->nama }}&quot;? Tindakan ini tidak bisa dibatalkan." data-confirm-judul="Hapus pilihan?">
              @csrf @method('DELETE')
              <button class="pil-btn danger" type="submit" aria-label="Hapus {{ $p->nama }}" @disabled($dipakai) @if($dipakai) title="Masih dipakai {{ $dipakai }} data" @endif>Hapus</button>
            </form>
          </div>
        </div>
      @empty
        <p class="panel-empty">Belum ada pilihan. Tambahkan di bawah.</p>
      @endforelse

      <form class="pil-tambah" method="POST" action="{{ route('admin.pilihan.store') }}">
        @csrf
        <input type="hidden" name="jenis" value="{{ $jenis }}">
        <input type="text" name="nama" maxlength="100" required placeholder="{{ $k['contoh'] }}" aria-label="Tambah {{ strtolower($k['label']) }}"
               @if ($errors->has('nama') && old('jenis') === $jenis) value="{{ old('nama') }}" aria-invalid="true" @endif>
        <button class="btn btn-blue btn-sm" type="submit">Tambah</button>
      </form>
      @if ($errors->has('nama') && old('jenis') === $jenis)<p class="f-err">{{ $errors->first('nama') }}</p>@endif
    </section>
  @endforeach
</div>
@endsection
