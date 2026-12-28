@extends('layouts.admin', ['title' => $r['label']])

@section('content')
@php($adaGambar = isset($r['fields']['gambar']))
<div class="adm-head">
  <div>
    <h1>{{ $r['label'] }}</h1>
    <p>{{ $items->total() }} data{{ $q !== '' || ! empty($saring['nilai']) ? ' sesuai pencarian/saringan' : '' }}@if ($menunggu) · <span class="lencana lencana-menunggu">{{ $menunggu }} menunggu verifikasi</span>@endif</p>
  </div>
  <a class="btn btn-blue" href="{{ route('admin.create', [$resource] + $daftar) }}">+ Tambah {{ $r['singular'] }}</a>
</div>

<form class="adm-search" method="GET" action="{{ route('admin.index', $resource) }}" role="search">
  <input type="search" name="q" value="{{ $q }}" placeholder="Cari {{ $r['singular'] }}..." aria-label="Cari {{ $r['singular'] }}">
  <button class="btn btn-ghost btn-sm" type="submit">Cari</button>
  @if ($q !== '')<a class="linkbtn" href="{{ route('admin.index', [$resource] + ($urut ? ['urut' => $urut] : [])) }}">Hapus pencarian</a>@endif
  @if (! empty($r['urut']))
    <label class="adm-urut">
      <span>Urutkan</span>
      <select name="urut" data-autosubmit>
        @foreach ($r['urut'] as $kunci => [$teks])
          <option value="{{ $kunci }}" @selected(($urut ?? array_key_first($r['urut'])) === $kunci)>{{ $teks }}</option>
        @endforeach
      </select>
    </label>
    <noscript><button class="btn btn-ghost btn-sm" type="submit">Terapkan</button></noscript>
  @endif
</form>

@if (! empty($saring['pilihan']))
  {{-- Saringan cepat kader: komisariat, rayon (mengikuti komisariat bila dipilih), dan status. --}}
  <form class="adm-saring" method="GET" action="{{ route('admin.index', $resource) }}" aria-label="Saring {{ strtolower($r['label']) }}">
    @if ($q !== '')<input type="hidden" name="q" value="{{ $q }}">@endif
    @foreach ($saring['pilihan'] as $kolom => $opsiSaring)
      <select id="s-{{ $kolom }}" name="{{ $kolom }}" aria-label="Saring {{ $kolom }}" data-autosubmit
              @if ($kolom === 'rayon' && isset($saring['pilihan']['komisariat'])) data-ikut="s-komisariat" data-bebas="1" data-peta="{{ json_encode($saring['peta'], JSON_UNESCAPED_UNICODE) }}" @endif>
        <option value="">{{ ucfirst($kolom) }}: Semua</option>
        @foreach ($opsiSaring as $kunciOpsi => $teks)
          @php($val = $kolom === 'status' ? $kunciOpsi : $teks)
          <option value="{{ $val }}" @selected(($saring['nilai'][$kolom] ?? '') === (string) $val)>{{ $teks }}</option>
        @endforeach
      </select>
    @endforeach
    @if ($saring['nilai'])<a class="linkbtn" href="{{ route('admin.index', [$resource] + ($q !== '' ? ['q' => $q] : [])) }}">Hapus saringan</a>@endif
    <noscript><button class="btn btn-ghost btn-sm" type="submit">Terapkan</button></noscript>
  </form>
@endif

{{-- Hapus banyak: kotak centang di tiap baris terhubung ke form ini lewat atribut form="hapus-banyak". --}}
<form id="hapus-banyak" method="POST" action="{{ route('admin.destroy.banyak', $resource) }}" data-hapus-banyak data-satuan="{{ $r['singular'] }}">
  @csrf @method('DELETE')
  @foreach ($daftar as $kunci => $nilaiDaftar)<input type="hidden" name="{{ in_array($kunci, ['komisariat', 'rayon', 'status'], true) ? 'saring_' . $kunci : $kunci }}" value="{{ $nilaiDaftar }}">@endforeach
</form>

@if ($r['setujui'] ?? false)
  <form id="setujui-banyak" method="POST" action="{{ route('admin.setujui.banyak', $resource) }}" data-setujui-banyak>
    @csrf @method('PATCH')
    @foreach ($daftar as $kunci => $nilaiDaftar)<input type="hidden" name="{{ in_array($kunci, ['komisariat', 'rayon', 'status'], true) ? 'saring_' . $kunci : $kunci }}" value="{{ $nilaiDaftar }}">@endforeach
  </form>
@endif

<div class="table-wrap">
  <div class="tscroll">
    <table>
      <thead>
        <tr>
          @if ($items->isNotEmpty())<th class="t-pilih"><label class="cek"><input type="checkbox" data-pilih-semua aria-label="Pilih semua {{ strtolower($r['label']) }} di halaman ini"></label></th>@endif
          @if ($adaGambar)<th>Foto</th>@endif
          @foreach ($r['columns'] as $label)<th>{{ $label }}</th>@endforeach
          <th class="t-aksi">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($items as $item)
          <tr id="data-{{ $item->id }}" @class(['baru-diubah' => session('diubah') === $item->id])>
            <td class="t-pilih"><label class="cek"><input type="checkbox" name="ids[]" value="{{ $item->id }}" form="hapus-banyak" data-pilih aria-label="Pilih {{ \Illuminate\Support\Str::limit((string) $item->{array_key_first($r['columns'])}, 60) }}"></label></td>
            @if ($adaGambar)
              <td><span class="mini thumb">@if ($item->gambarUrl())<img class="pimg" src="{{ $item->gambarUrl() }}" alt="" loading="lazy">@else<x-foto :kind="$item->foto ?? 'portrait'" :seed="$item->id" />@endif</span></td>
            @endif
            @foreach ($r['columns'] as $kolom => $label)
              @php($nilai = $item->{$kolom})
              @if ($kolom === 'divalidasi_nama')
                <td class="t-validasi">@if ($nilai){{ $nilai }}<small>{{ $item->divalidasi_pada?->translatedFormat('d M Y, H.i') }}</small>@else<span class="t-kosong">–</span>@endif</td>
                @continue
              @endif
              @if ($kolom === 'dilihat')
                <td class="t-dilihat">{{ number_format((int) $nilai, 0, ',', '.') }} kali</td>
                @continue
              @endif
              @if (isset($r['nilai_kolom'][$kolom]))
                <td><span @class(['lencana', 'lencana-' . $nilai])>{{ $r['nilai_kolom'][$kolom][$nilai] ?? $nilai }}</span></td>
                @continue
              @endif
              <td @class(['t-utama' => $loop->first, 't-tanggal' => $nilai instanceof \Carbon\CarbonInterface])>{{ $nilai instanceof \Carbon\CarbonInterface ? $nilai->translatedFormat('d M Y') : (is_bool($nilai) ? ($nilai ? 'Ya' : 'Tidak') : \Illuminate\Support\Str::limit((string) $nilai, 60)) }}</td>
            @endforeach
            @php($namaBaris = \Illuminate\Support\Str::limit((string) $item->{array_key_first($r['columns'])}, 60))
            <td class="t-aksi"><div class="aksi">
              @if ($r['public'])<a class="ikonbtn" href="{{ ($r['public'])($item) }}" target="_blank" rel="noopener" title="Lihat di situs" aria-label="Lihat di situs: {{ $namaBaris }}"><x-ikon nama="lihat" /></a>@endif
              @if (($r['setujui'] ?? false) && $item->status === 'menunggu')
                <form method="POST" action="{{ route('admin.setujui', [$resource, $item->id]) }}">
                  @csrf @method('PATCH')
                  @foreach ($daftar as $kunci => $nilaiDaftar)<input type="hidden" name="{{ in_array($kunci, ['komisariat', 'rayon', 'status'], true) ? 'saring_' . $kunci : $kunci }}" value="{{ $nilaiDaftar }}">@endforeach
                  <button type="submit" class="ikonbtn setujui" title="Setujui" aria-label="Setujui: {{ $namaBaris }}"><x-ikon nama="setujui" /></button>
                </form>
              @endif
              <a class="ikonbtn ubah" href="{{ route('admin.edit', [$resource, $item->id] + $daftar) }}" title="Ubah" aria-label="Ubah: {{ $namaBaris }}"><x-ikon nama="ubah" /></a>
              <form method="POST" action="{{ route('admin.destroy', [$resource, $item->id]) }}" data-confirm="Hapus {{ $r['singular'] }} ini? Tindakan ini tidak bisa dibatalkan." data-confirm-judul="Hapus {{ $r['singular'] }}?">
                @csrf @method('DELETE')
                @foreach ($daftar as $kunci => $nilaiDaftar)<input type="hidden" name="{{ in_array($kunci, ['komisariat', 'rayon', 'status'], true) ? 'saring_' . $kunci : $kunci }}" value="{{ $nilaiDaftar }}">@endforeach
                <button type="submit" class="ikonbtn hapus" title="Hapus" aria-label="Hapus: {{ $namaBaris }}"><x-ikon nama="hapus" /></button>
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

<div class="adm-pilihbar" id="pilihbar" role="region" aria-label="Aksi {{ strtolower($r['label']) }} terpilih" hidden>
  <p><b data-jumlah-pilih>0</b> {{ $r['singular'] }} dipilih</p>
  <button type="button" class="btn btn-sm btn-pilih-batal" data-batal-pilih>Batal pilih</button>
  @if ($r['setujui'] ?? false)<button type="button" class="btn btn-sm btn-yellow" data-setujui-terpilih>Setujui terpilih</button>@endif
  <button type="submit" form="hapus-banyak" class="btn btn-sm btn-merah">Hapus terpilih</button>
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
