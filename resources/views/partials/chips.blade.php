{{-- $opsi: daftar pilihan, $aktif: nilai aktif (null = Semua), $param: nama query string, $route: nama rute --}}
<div class="chips">
  <a class="chip-btn {{ $aktif ? '' : 'on' }}" href="{{ route($route, array_filter(request()->except([$param, 'page']))) }}">Semua</a>
  @foreach ($opsi as $o)
    <a class="chip-btn {{ $aktif === $o ? 'on' : '' }}" href="{{ route($route, array_filter([...request()->except(['page']), $param => $o])) }}">{{ $o }}</a>
  @endforeach
</div>
