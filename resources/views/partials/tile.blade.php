@php $img = ($photo ?? null) ?: $item->image; @endphp
<a class="tile" href="{{ $item->url }}">
  @if ($img)<span class="tile-img"><img {!! pic($img, '(max-width:620px) 92vw, (max-width:980px) 46vw, 420px') !!} alt="" loading="lazy"></span>@endif
  <div><h3>{{ $item->title }}</h3><p>{{ $item->summary }}</p></div>
</a>
