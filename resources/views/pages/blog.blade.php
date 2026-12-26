@extends('layouts.app', ['title' => 'Blog'])

@section('content')
<x-page-head crumb="Blog" title="Blog & Artikel"
  text="Berita, artikel, dan tulisan terbaru dari Pengurus Cabang." :seed="512" kind="class" />

<section class="section">
  <div class="container">
    <div class="toolbar" id="daftar">
      <form class="search" method="GET" action="{{ route('blog') }}" role="search">
        @if ($kat)<input type="hidden" name="kat" value="{{ $kat }}">@endif
        @if ($tag !== '')<input type="hidden" name="tag" value="{{ $tag }}">@endif
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari artikel atau penulis..." aria-label="Cari artikel">
      </form>
      @include('partials.chips', ['opsi' => \App\Models\Pilihan::daftar('kategori_artikel'), 'aktif' => $kat, 'param' => 'kat', 'route' => 'blog'])
    </div>

    @if ($tagPopuler->isNotEmpty())
      <div class="tag-cloud">
        <span>Tag populer:</span>
        @foreach ($tagPopuler as $t)
          <a @class(['on' => $tag === $t]) href="{{ route('blog', array_filter(['tag' => $tag === $t ? null : $t, 'kat' => $kat, 'q' => $q])) }}">#{{ $t }}</a>
        @endforeach
      </div>
    @endif

    <div class="blog-list">
      @forelse ($artikel as $a)
        <a class="article" href="{{ route('blog.show', $a) }}">
          <div class="cover"><x-foto :kind="$a->foto" :seed="500 + $a->id" :src="$a->gambarUrl()" /></div>
          <div class="card-body">
            <span class="badge {{ $a->badgeClass() }}">{{ $a->kategori }}</span>
            <h3>{{ $a->judul }}</h3>
            <p>{{ $a->ringkasan }}</p>
            <div class="tags">@foreach ($a->tags ?? [] as $t)<span>{{ $t }}</span>@endforeach</div>
            <div class="meta">{{ $a->tanggal->translatedFormat('d M Y') }} · {{ $a->penulis }}</div>
          </div>
        </a>
      @empty
        <div class="empty">
          @if ($q !== '') Artikel untuk “{{ $q }}” tidak ditemukan. @elseif ($tag !== '') Belum ada artikel dengan tag #{{ $tag }}. @else Belum ada artikel pada kategori ini. @endif
        </div>
      @endforelse
    </div>

    @if ($artikel->hasPages())
      <nav class="pager" aria-label="Halaman artikel">
        @if ($artikel->onFirstPage())
          <span class="disabled" aria-hidden="true">‹</span>
        @else
          <a href="{{ $artikel->previousPageUrl() }}#daftar" aria-label="Halaman sebelumnya">‹</a>
        @endif
        @foreach (range(1, $artikel->lastPage()) as $p)
          @if ($p === $artikel->currentPage())
            <span class="on" aria-current="page">{{ $p }}</span>
          @else
            <a href="{{ $artikel->url($p) }}#daftar">{{ $p }}</a>
          @endif
        @endforeach
        @if ($artikel->hasMorePages())
          <a href="{{ $artikel->nextPageUrl() }}#daftar" aria-label="Halaman berikutnya">›</a>
        @else
          <span class="disabled" aria-hidden="true">›</span>
        @endif
      </nav>
    @endif
  </div>
</section>
@endsection
