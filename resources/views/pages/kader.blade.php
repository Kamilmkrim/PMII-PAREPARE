@extends('layouts.app', ['title' => 'Data Kader'])

@section('content')
<x-page-head halaman="kader" crumb="Kader" :seed="260" />

<section class="section">
  <div class="container">
    <div class="kstats">
      @foreach (\App\Models\Pilihan::daftar('jenjang') as $j)
        <div class="kstat"><small>{{ $j }}</small><b>{{ $perJenjang[$j] ?? 0 }}</b></div>
      @endforeach
    </div>

    @if (auth()->user()->isKader())
      <div class="bagikan-formulir">
        <p><b>Data pribadi Anda</b> Lihat biodata lengkap Anda, perbarui alamat atau kontak, dan ganti sandi.</p>
        <div class="bagikan-formulir-aksi"><a class="btn btn-blue btn-sm" href="{{ route('kader.saya') }}">Buka data saya</a></div>
      </div>
    @else
    {{-- Tautan formulir publik untuk dibagikan pengurus ke kader (grup WhatsApp dan sebagainya). --}}
    <div class="bagikan-formulir">
      <p><b>Formulir data kader</b> Bagikan tautan ini agar kader mengisi biodatanya sendiri. Isian masuk ke admin untuk diperiksa dulu.</p>
      <div class="bagikan-formulir-aksi">
        <a class="btn btn-ghost btn-sm" href="{{ route('isi-kader') }}" target="_blank" rel="noopener">Buka formulir</a>
        <button class="btn btn-blue btn-sm" type="button" data-copy="{{ route('isi-kader') }}">Salin tautan</button>
      </div>
    </div>
    @endif

    <form class="filters" method="GET" action="{{ route('kader') }}">
      <div class="field"><input type="search" name="cari" placeholder="Cari nama lalu Enter" value="{{ $f['cari'] }}" aria-label="Cari nama"></div>
      @foreach ([['jenjang', 'Jenjang', \App\Models\Pilihan::daftar('jenjang')], ['kom', 'Komisariat', \App\Models\Pilihan::daftar('komisariat')], ['rayon', 'Rayon', \App\Models\Pilihan::daftar('rayon')]] as [$key, $label, $opsi])
        <div class="field">
          <select name="{{ $key }}" aria-label="{{ $label }}" data-autosubmit>
            <option value="">{{ $label }}: Semua</option>
            @foreach ($opsi as $val => $o)
              @php($val = is_int($val) ? $o : $val)
              <option value="{{ $val }}" @selected($f[$key] === $val)>{{ $o }}</option>
            @endforeach
          </select>
        </div>
      @endforeach
      <a class="btn btn-ghost" href="{{ route('kader') }}">Reset</a>
    </form>

    <div class="table-wrap">
      <div class="tscroll">
        <table>
          <thead><tr><th>No</th><th>Nama</th><th>Komisariat</th><th>Rayon</th><th>Jenjang</th></tr></thead>
          <tbody>
            @forelse ($kader as $m)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td><span class="who"><span class="mini"><x-foto kind="portrait" :seed="1000 + $m->id" /></span>{{ $m->nama }}</span></td>
                <td>{{ $m->komisariat ?: '–' }}</td>
                <td>{{ $m->rayon ?: '–' }}</td>
                <td>{{ $m->jenjangRingkas() }}</td>
              </tr>
            @empty
              <tr><td colspan="5">Tidak ditemukan data yang sesuai</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="count">Menampilkan {{ $kader->count() }} dari {{ $total }} data</div>
    </div>
  </div>
</section>
@endsection
