@php
    $items = collect($s['items'] ?? []);
    $brief = $items->every(fn ($i) => empty($i['text']) && empty($i['image']));
    $photo = $items->contains(fn ($i) => !empty($i['image']));
@endphp
<section>
  @if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif
  @if (!empty($s['intro']))<div class="prose">{!! $s['intro'] !!}</div>@endif
  <ul class="points {{ $brief ? 'brief' : '' }} {{ $photo ? 'has-photo' : '' }}">
    @foreach ($items as $i)
      <li>
        @if (!empty($i['image']))<img class="cover-img" {!! pic($i['image'], '(max-width:620px) 92vw, 460px') !!} alt="" loading="lazy">@endif
        @if ($photo)<div class="in">@endif
        @if (!empty($i['icon_image']))<img class="pic-icon" {!! pic($i['icon_image'], '(max-width:620px) 92vw, 460px') !!} alt="" loading="lazy">
        @elseif (empty($i['image']))<span class="chip-icon">{{ icon($i['icon'] ?? null, 30) }}</span>@endif
        <h3>{{ $i['title'] ?? '' }}</h3>
        @if (!empty($i['text']))<div class="prose">{!! $i['text'] !!}</div>@endif
        @if ($photo)</div>@endif
      </li>
    @endforeach
  </ul>
  @if (!empty($s['outro']))<div class="prose after">{!! $s['outro'] !!}</div>@endif
</section>
