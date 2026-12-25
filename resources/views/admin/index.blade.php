@extends('layouts.admin', ['title' => $r['label']])

@section('content')
@php($adaGambar = isset($r['fields']['gambar']))
<div class="admin-head">
  <div>
    <h1>{{ $r['label'] }}</h1>
    <p>{{ $items->total() }} data</p>
  </div>
  <a class="btn btn-blue" href="{{ route('admin.create', $resource) }}">+ Tambah {{ $r['singular'] }}</a>
</div>

<form class="search admin-search" method="GET" action="{{ route('admin.index', $resource) }}" role="search">
  <input type="search" name="q" value="{{ $q }}" placeholder="Cari {{ $r['singular'] }}..." aria-label="Cari {{ $r['singular'] }}">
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
          <tr>
            @if ($adaGambar)
              <td><span class="mini thumb">@if ($item->gambarUrl())<img class="pimg" src="{{ $item->gambarUrl() }}" alt="" loading="lazy">@else<x-foto :kind="$item->foto ?? 'portrait'" :seed="$item->id" />@endif</span></td>
            @endif
            @foreach ($r['columns'] as $kolom => $label)
              @php($nilai = $item->{$kolom})
              <td class="{{ $loop->first ? 't-utama' : '' }}">{{ $nilai instanceof \Carbon\CarbonInterface ? $nilai->translatedFormat('d M Y') : (is_bool($nilai) ? ($nilai ? 'Ya' : 'Tidak') : \Illuminate\Support\Str::limit((string) $nilai, 60)) }}</td>
            @endforeach
            <td class="t-aksi">
              @if ($r['public'])<a class="linkbtn" href="{{ ($r['public'])($item) }}" target="_blank" rel="noopener">Lihat</a>@endif
              <a class="linkbtn" href="{{ route('admin.edit', [$resource, $item->id]) }}">Ubah</a>
              <form method="POST" action="{{ route('admin.destroy', [$resource, $item->id]) }}" data-confirm="Hapus {{ $r['singular'] }} ini? Tindakan ini tidak bisa dibatalkan.">
                @csrf @method('DELETE')
                <button type="submit" class="linkbtn danger">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="{{ count($r['columns']) + ($adaGambar ? 2 : 1) }}">@if ($q !== '') Tidak ada hasil untuk “{{ $q }}”. @else Belum ada data. @endif</td></tr>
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
