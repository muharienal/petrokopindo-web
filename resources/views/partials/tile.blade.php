@php $img = ($photo ?? null) ?: $item->image; @endphp
<a class="tile" href="{{ $item->url }}">
  @if ($img)<span class="tile-img"><img src="{{ media($img) }}" alt="" loading="lazy"></span>@endif
  <div><h3>{{ $item->title }}</h3><p>{{ $item->summary }}</p></div>
</a>
