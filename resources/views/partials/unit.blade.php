<article class="unit" data-category="{{ $unit->data['category'] ?? '' }}">
  <a class="unit-img" href="{{ $unit->url }}" tabindex="-1" aria-hidden="true"><img class="{{ str_contains((string) $unit->image, 'forklift') ? '' : 'photo' }}" {!! pic($unit->image, '(max-width:640px) 92vw, 420px') !!} alt="" loading="lazy"></a>
  <div class="unit-body">
    <{{ $tag ?? "h3" }}><a href="{{ $unit->url }}">{{ $unit->data['category'] ?? '' }} {{ $unit->data['capacity'] ?? '' }}</a></{{ $tag ?? "h3" }}>
    <dl class="specs">@foreach ($unit->data['specs'] ?? [] as $s)<div><dt>{{ $s['label'] }}</dt><dd>{{ $s['value'] }}</dd></div>@endforeach</dl>
    <div class="btns"><a class="btn btn-sm" href="/minta-penawaran?layanan={{ rawurlencode($unit->title) }}">Minta penawaran</a><a class="btn btn-line btn-sm" href="{{ $unit->url }}">Detail</a></div>
  </div>
</article>
