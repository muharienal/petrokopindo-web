<section>
  @if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif
  @if (!empty($s['intro']))<div class="prose" style="margin-bottom:22px">{!! $s['intro'] !!}</div>@endif
  @foreach ($s['items'] ?? [] as $i)<details class="fold"><summary>{{ $i['title'] ?? '' }}{{ icon('chevron-down', 20) }}</summary><div class="prose">{!! $i['text'] ?? '' !!}</div></details>@endforeach
  @if (!empty($s['outro']))<div class="prose after">{!! $s['outro'] !!}</div>@endif
</section>
