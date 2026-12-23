<section>
  @if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif
  @if (!empty($s['intro']))<div class="prose">{!! $s['intro'] !!}</div>@endif
  <ol class="timeline">
    @foreach ($s['items'] ?? [] as $i)<li><div class="year">{{ $i['year'] ?? '' }}</div><div class="what"><h3>{{ $i['title'] ?? '' }}</h3><div class="prose">{!! $i['text'] ?? '' !!}</div></div></li>@endforeach
  </ol>
</section>
