@extends('layouts.admin', ['title' => $r['label']])

@section('content')
@php($adaGambar = isset($r['fields']['gambar']))
<div class="adm-head">
  <div>
    <h1>{{ $r['label'] }}</h1>
    <p>{{ $items->total() }} data{{ $q !== '' ? ' cocok dengan pencarian' : '' }}</p>
  </div>
  <a class="btn btn-blue" href="{{ route('admin.create', [$resource] + $daftar) }}">+ Tambah {{ $r['singular'] }}</a>
</div>

<form class="adm-search" method="GET" action="{{ route('admin.index', $resource) }}" role="search">
  <input type="search" name="q" value="{{ $q }}" placeholder="Cari {{ $r['singular'] }}..." aria-label="Cari {{ $r['singular'] }}">
  <button class="btn btn-ghost btn-sm" type="submit">Cari</button>
  @if ($q !== '')<a class="linkbtn" href="{{ route('admin.index', $resource) }}">Hapus pencarian</a>@endif
</form>

<div class="table-wrap">
  <div class="tscroll">
    <table>
      <thead>
        <tr>
          @if ($adaGambar)<th>Foto</th>@endif
          @foreach ($r['columns'] as $label)<th>{{ $label }}</th>@endforeach
          <th class="t-aksi">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($items as $item)
          <tr id="data-{{ $item->id }}" @class(['baru-diubah' => session('diubah') === $item->id])>
            @if ($adaGambar)
              <td><span class="mini thumb">@if ($item->gambarUrl())<img class="pimg" src="{{ $item->gambarUrl() }}" alt="" loading="lazy">@else<x-foto :kind="$item->foto ?? 'portrait'" :seed="$item->id" />@endif</span></td>
            @endif
            @foreach ($r['columns'] as $kolom => $label)
              @php($nilai = $item->{$kolom})
              <td class="{{ $loop->first ? 't-utama' : '' }}">{{ $nilai instanceof \Carbon\CarbonInterface ? $nilai->translatedFormat('d M Y') : (is_bool($nilai) ? ($nilai ? 'Ya' : 'Tidak') : \Illuminate\Support\Str::limit((string) $nilai, 60)) }}</td>
            @endforeach
            <td class="t-aksi"><div class="aksi">
              @if ($r['public'])<a class="linkbtn" href="{{ ($r['public'])($item) }}" target="_blank" rel="noopener">Lihat</a>@endif
              <a class="linkbtn" href="{{ route('admin.edit', [$resource, $item->id] + $daftar) }}">Ubah</a>
              <form method="POST" action="{{ route('admin.destroy', [$resource, $item->id]) }}" data-confirm="Hapus {{ $r['singular'] }} ini? Tindakan ini tidak bisa dibatalkan.">
                @csrf @method('DELETE')
                @foreach ($daftar as $kunci => $nilaiDaftar)<input type="hidden" name="{{ $kunci }}" value="{{ $nilaiDaftar }}">@endforeach
                <button type="submit" class="linkbtn danger">Hapus</button>
              </form>
            </div></td>
          </tr>
        @empty
          <tr><td class="t-empty" colspan="{{ count($r['columns']) + ($adaGambar ? 2 : 1) }}">
            @if ($q !== '') Tidak ada hasil untuk “{{ $q }}”.
            @else Belum ada {{ $r['singular'] }}. <a class="btn btn-blue btn-sm" href="{{ route('admin.create', $resource) }}">Tambah {{ $r['singular'] }} pertama</a>
            @endif
          </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@if ($items->hasPages())
  <nav class="pager" aria-label="Halaman">
    @if ($items->onFirstPage())<span class="disabled" aria-hidden="true">‹</span>@else<a href="{{ $items->previousPageUrl() }}" aria-label="Sebelumnya">‹</a>@endif
    @foreach (range(1, $items->lastPage()) as $p)
      @if ($p === $items->currentPage())<span class="on" aria-current="page">{{ $p }}</span>@else<a href="{{ $items->url($p) }}">{{ $p }}</a>@endif
    @endforeach
    @if ($items->hasMorePages())<a href="{{ $items->nextPageUrl() }}" aria-label="Berikutnya">›</a>@else<span class="disabled" aria-hidden="true">›</span>@endif
  </nav>
@endif
@endsection
