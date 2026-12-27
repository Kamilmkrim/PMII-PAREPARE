@props(['kind' => 'crowd', 'seed' => 0, 'label' => null, 'src' => null, 'eager' => false, 'fokus' => null])
@if ($src)
  {{-- fokus: bagian foto yang tampil saat dipotong (object-position), diatur admin. --}}
  <img class="pimg" src="{{ $src }}" alt="{{ $label ?? '' }}" @unless($eager) loading="lazy" @endunless decoding="async" @if ($fokus && preg_match('/^\d{1,3}(\.\d)?% \d{1,3}(\.\d)?%$/', $fokus)) style="object-position: {{ $fokus }}" @endif>
@else
  <span data-foto="{{ $kind }}" data-seed="{{ $seed }}" @if($label) data-label="{{ $label }}" @endif></span>
@endif
