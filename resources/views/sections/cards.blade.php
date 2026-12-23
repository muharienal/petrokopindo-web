@php $brief = collect($s['items'] ?? [])->every(fn ($i) => empty($i['text']) && empty($i['image'])); @endphp
<section>
  @if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif
  @if (!empty($s['intro']))<div class="prose">{!! $s['intro'] !!}</div>@endif
  <ul class="points {{ $brief ? 'brief' : '' }}">
    @foreach ($s['items'] ?? [] as $i)
      <li>
        @if (!empty($i['image']))<img src="{{ media($i['image']) }}" alt="" loading="lazy">@else{{ icon($i['icon'] ?? null, $brief ? 24 : 30) }}@endif
        <h3>{{ $i['title'] ?? '' }}</h3>
        @if (!empty($i['text']))<div class="prose">{!! $i['text'] !!}</div>@endif
      </li>
    @endforeach
  </ul>
  @if (!empty($s['outro']))<div class="prose after">{!! $s['outro'] !!}</div>@endif
</section>
