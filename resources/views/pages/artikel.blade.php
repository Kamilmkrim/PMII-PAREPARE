@extends('layouts.app', ['title' => $artikel->judul])

@section('content')
<section class="section">
  <div class="container article-page">
    <a class="back" href="{{ route('blog') }}">← Kembali ke blog</a>
    <span class="badge {{ $artikel->badgeClass() }}">{{ $artikel->kategori }}</span>
    <h1 style="margin-top:14px">{{ $artikel->judul }}</h1>
    <div class="meta">{{ $artikel->penulis }} · {{ $artikel->tanggal->translatedFormat('d M Y') }}</div>
    <div class="cover"><x-foto :kind="$artikel->foto" :seed="500 + $artikel->id" :src="$artikel->gambarUrl()" :label="$artikel->judul" eager /></div>
    <figcaption>{{ $artikel->gambar ? $artikel->judul : 'Foto ilustrasi.' }}</figcaption>
    <div class="body">
      @foreach ($artikel->isi as $p)
        <p>{{ $p }}</p>
      @endforeach
    </div>
    @if ($artikel->sumber)
      <p class="sumber">Artikel ini ringkasan dari {{ $artikel->penulis }}. <a class="btn btn-ghost btn-sm" href="{{ $artikel->sumber }}" target="_blank" rel="noopener">Baca di sumber asli</a></p>
    @endif
    <div class="tags" style="margin-top:36px">@foreach ($artikel->tags ?? [] as $t)<a href="{{ route('blog', ['tag' => $t]) }}">#{{ $t }}</a>@endforeach</div>
    @include('partials.share', ['url' => route('blog.show', $artikel), 'judul' => $artikel->judul])
  </div>
</section>

<section class="section alt">
  <div class="container">
    <div class="head"><span class="eyebrow">Baca Juga</span><h2>Artikel Terkait</h2></div>
    <div class="grid-3">
      @foreach ($lain as $a)
        @include('partials.artikel-card', ['a' => $a])
      @endforeach
    </div>
  </div>
</section>
@endsection
