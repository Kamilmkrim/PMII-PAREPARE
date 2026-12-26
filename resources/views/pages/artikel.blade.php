@extends('layouts.app', ['title' => $artikel->judul, 'meta' => [
    'description' => $artikel->ringkasan, 'gambar' => $artikel->gambar, 'type' => 'article', 'terbit' => $artikel->tanggal,
]])

@section('content')
<section class="section">
  {{-- Layar lebar: kolom bacaan (lebar nyaman dibaca) + kolom samping yang melebar mengikuti layar. --}}
  <div class="container article-page baca">
    <header class="baca-kepala">
      <a class="back" href="{{ route('blog') }}">← Kembali ke blog</a>
      <span class="badge {{ $artikel->badgeClass() }}">{{ $artikel->kategori }}</span>
      <h1>{{ $artikel->judul }}</h1>
      <div class="meta">{{ $artikel->penulis }} · {{ $artikel->tanggal->translatedFormat('d M Y') }}</div>
    </header>

    <div class="baca-utama">
      <div class="cover"><x-foto :kind="$artikel->foto" :seed="500 + $artikel->id" :src="$artikel->gambarUrl()" :label="$artikel->judul" eager /></div>
      <figcaption>{{ $artikel->gambar ? $artikel->judul : 'Foto ilustrasi.' }}</figcaption>
      <div class="body">
        @foreach ($artikel->isi as $p)
          <p>{{ $p }}</p>
        @endforeach
      </div>
    </div>

    <aside class="baca-samping" aria-label="Info artikel">
      @if ($artikel->sumber)
        <p class="sumber">Artikel ini ringkasan dari {{ $artikel->penulis }}. <a class="btn btn-ghost btn-sm" href="{{ $artikel->sumber }}" target="_blank" rel="noopener">Baca di sumber asli</a></p>
      @endif
      @if (!empty($artikel->tags))
        <div class="tags baca-tags">@foreach ($artikel->tags as $t)<a href="{{ route('blog', ['tag' => $t]) }}">#{{ $t }}</a>@endforeach</div>
      @endif
      @include('partials.share', ['url' => route('blog.show', $artikel), 'judul' => $artikel->judul])

      @if ($lain->isNotEmpty())
        <div class="baca-terkait">
          <h2>Artikel Terkait</h2>
          <div class="terkait-list">
            @foreach ($lain as $a)
              <a class="terkait" href="{{ route('blog.show', $a) }}">
                <span class="terkait-foto"><x-foto :kind="$a->foto" :seed="500 + $a->id" :src="$a->gambarUrl()" /></span>
                <span class="terkait-teks"><span class="badge {{ $a->badgeClass() }}">{{ $a->kategori }}</span><b>{{ $a->judul }}</b><small>{{ $a->tanggal->translatedFormat('d M Y') }}</small></span>
              </a>
            @endforeach
          </div>
        </div>
      @endif
    </aside>
  </div>
</section>

@if ($lain->isNotEmpty())
<section class="section alt baca-terkait-bawah">
  <div class="container">
    <div class="head"><span class="eyebrow">Baca Juga</span><h2>Artikel Terkait</h2></div>
    <div class="grid-3">
      @foreach ($lain as $a)
        @include('partials.artikel-card', ['a' => $a])
      @endforeach
    </div>
  </div>
</section>
@endif
@endsection
