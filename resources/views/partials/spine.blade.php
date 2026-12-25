{{-- Sampul buku: foto unggahan bila ada, bila tidak sampul warna dengan judul --}}
@if ($b->gambarUrl())
  <div class="spine has-img"><img class="pimg" src="{{ $b->gambarUrl() }}" alt="Sampul {{ $b->judul }}" loading="lazy" decoding="async"></div>
@else
  <div class="spine"><span data-cover="{{ $b->id }}"></span>
    <small>{{ $b->kategori }}</small>
    <b @if(!empty($besar)) style="font-size:26px" @endif>{{ $b->judul }}</b>
  </div>
@endif
