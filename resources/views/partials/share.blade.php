@php($u = urlencode($url))
@php($t = urlencode($judul))
<div class="share">
  <span>Bagikan:</span>
  <a href="https://wa.me/?text={{ $t }}%20{{ $u }}" target="_blank" rel="noopener" aria-label="Bagikan ke WhatsApp">WA</a>
  <a href="https://www.facebook.com/sharer/sharer.php?u={{ $u }}" target="_blank" rel="noopener" aria-label="Bagikan ke Facebook">Fb</a>
  <a href="https://twitter.com/intent/tweet?url={{ $u }}&text={{ $t }}" target="_blank" rel="noopener" aria-label="Bagikan ke X">X</a>
  <a href="https://t.me/share/url?url={{ $u }}&text={{ $t }}" target="_blank" rel="noopener" aria-label="Bagikan ke Telegram">Tg</a>
  <button type="button" data-copy="{{ $url }}" aria-label="Salin tautan">Salin tautan</button>
</div>
