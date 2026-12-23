<section>
  @if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif
  @if (!empty($s['intro']))<div class="prose">{!! $s['intro'] !!}</div>@endif
  <ul class="go-cards">
    @foreach ($s['items'] ?? [] as $i)
      <li><a href="{{ $i['url'] ?? '#' }}"><span class="chip-icon">{{ icon($i['icon'] ?? null, 28) }}</span><span><strong>{{ $i['title'] ?? '' }}</strong>{{ $i['text'] ?? '' }}</span>{{ icon('arrow-up-right', 20) }}</a></li>
    @endforeach
  </ul>
</section>
