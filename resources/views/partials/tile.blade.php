<button type="button" class="tile" data-cap="{{ $g->caption }}" data-kat="{{ $g->kategori }}" data-kind="{{ $g->foto }}" data-seed="{{ 900 + $g->id }}" @if($g->gambarUrl()) data-src="{{ $g->gambarUrl() }}" @endif aria-label="Buka foto: {{ $g->caption }}">
  <x-foto :kind="$g->foto" :seed="900 + $g->id" :src="$g->gambarUrl()" :fokus="$g->fokus" />
</button>
