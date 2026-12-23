<section>
  @if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif
  @if (!empty($s['intro']))<div class="prose">{!! $s['intro'] !!}</div>@endif
  <ol class="steps">
    @foreach ($s['items'] ?? [] as $i)<li><h3>{{ $i['title'] ?? '' }}</h3>@if (!empty($i['text']))<div class="prose">{!! $i['text'] !!}</div>@endif</li>@endforeach
  </ol>
  @if (!empty($s['outro']))<div class="prose after">{!! $s['outro'] !!}</div>@endif
</section>
