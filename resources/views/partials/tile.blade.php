@php $img = ($photo ?? null) ?: $item->image; @endphp
<a class="tile" data-peek href="{{ $item->url }}">
  @if ($img)<span class="tile-img"><img {!! pic($img, '(max-width:620px) 92vw, (max-width:980px) 46vw, 420px') !!} alt="" loading="lazy"></span>@endif
  <div><h2>{{ $item->title }}</h2><p>{{ $item->summary }}</p></div>
</a>
