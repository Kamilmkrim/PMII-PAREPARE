@props(['kind' => 'crowd', 'seed' => 0, 'label' => null, 'src' => null, 'eager' => false])
@if ($src)
  <img class="pimg" src="{{ $src }}" alt="{{ $label ?? '' }}" @unless($eager) loading="lazy" @endunless decoding="async">
@else
  <span data-foto="{{ $kind }}" data-seed="{{ $seed }}" @if($label) data-label="{{ $label }}" @endif></span>
@endif
