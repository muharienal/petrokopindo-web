<section>
  @if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif
  @if (!empty($s['intro']))<div class="prose">{!! $s['intro'] !!}</div>@endif
  <ol class="steps {{ collect($s['items'] ?? [])->contains(fn ($i) => !empty($i['icon_image']) || !empty($i['icon'])) ? 'pics' : '' }}">
    @foreach ($s['items'] ?? [] as $i)<li>@if (!empty($i['icon_image']))<img src="{{ thumb($i['icon_image']) }}" decoding="async" alt="" loading="lazy">@elseif (!empty($i['icon']))<span class="chip-icon">{{ icon($i['icon'], 30) }}</span>@endif<h3>{{ $i['title'] ?? '' }}</h3>@if (!empty($i['text']))<div class="prose">{!! $i['text'] !!}</div>@endif</li>@endforeach
  </ol>
  @if (!empty($s['outro']))<div class="prose after">{!! $s['outro'] !!}</div>@endif
</section>
