@php $plain = collect($s['items'] ?? [])->every(fn ($i) => empty($i['note'])); @endphp
<section>
  @if (!empty($s['image']))<div class="with-image"><div>@endif
  @if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif
  @if (!empty($s['intro']))<div class="prose">{!! $s['intro'] !!}</div>@endif
  <ul class="quick {{ $plain ? 'plain' : '' }}">
    @foreach ($s['items'] ?? [] as $i)<li>@if ($plain){{ icon('check', 20) }}@endif<div>{{ $i['title'] ?? '' }}</div>@if (!empty($i['note']))<span>{{ $i['note'] }}</span>@endif</li>@endforeach
  </ul>
  @if (!empty($s['image']))</div><figure class="photo"><img {!! pic($s['image'], '(max-width:1180px) 92vw, 480px') !!} alt="" loading="lazy"></figure></div>@endif
</section>
