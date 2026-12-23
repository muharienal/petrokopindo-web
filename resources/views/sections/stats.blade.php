<section>
  @if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif
  @if (!empty($s['intro']))<div class="prose">{!! $s['intro'] !!}</div>@endif
  <dl class="numbers">@foreach ($s['items'] ?? [] as $i)<div><dt>{{ $i['label'] ?? '' }}</dt><dd>{{ $i['value'] ?? '' }}</dd></div>@endforeach</dl>
  @if (!empty($s['outro']))<div class="prose">{!! $s['outro'] !!}</div>@endif
</section>
