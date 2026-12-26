@php($u = urlencode($url))
@php($t = urlencode($judul))
<div class="share">
  <span>Bagikan:</span>
  @foreach ([
      ['whatsapp', 'WhatsApp', "https://wa.me/?text={$t}%20{$u}"],
      ['facebook', 'Facebook', "https://www.facebook.com/sharer/sharer.php?u={$u}"],
      ['x', 'X', "https://twitter.com/intent/tweet?url={$u}&text={$t}"],
      ['telegram', 'Telegram', "https://t.me/share/url?url={$u}&text={$t}"],
  ] as [$ikon, $nama, $link])
    <a class="sh-{{ $ikon }}" href="{{ $link }}" target="_blank" rel="noopener" aria-label="Bagikan ke {{ $nama }}" title="{{ $nama }}">@include('partials.ikon-sosial', ['ikon' => $ikon])</a>
  @endforeach
  <button class="sh-salin" type="button" data-copy="{{ $url }}">@include('partials.ikon-sosial', ['ikon' => 'tautan']) Salin tautan</button>
</div>
