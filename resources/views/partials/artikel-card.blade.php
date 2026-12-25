<a class="card" href="{{ route('blog.show', $a) }}">
  <div class="cover"><x-foto :kind="$a->foto" :seed="500 + $a->id" :src="$a->gambarUrl()" /></div>
  <div class="card-body">
    <span class="badge {{ $a->badgeClass() }}">{{ $a->kategori }}</span>
    <h3>{{ $a->judul }}</h3>
    <p>{{ $a->ringkasan }}</p>
    <div class="meta">{{ $a->penulis }} · {{ $a->tanggal->translatedFormat('d M Y') }}</div>
  </div>
</a>
