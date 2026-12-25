@props(['crumb', 'title', 'text', 'seed' => 47, 'kind' => 'crowd'])
<section class="page-head">
  <div class="ph-photo"><x-foto :kind="$kind" :seed="$seed" /></div>
  <div class="container">
    <div class="crumb"><a href="{{ route('beranda') }}">Beranda</a> / {{ $crumb }}</div>
    <h1>{{ $title }}</h1>
    <p>{{ $text }}</p>
  </div>
</section>
