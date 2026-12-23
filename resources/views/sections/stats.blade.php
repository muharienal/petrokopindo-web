<section>
  @if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif
  @if (!empty($s['intro']))<div class="prose">{!! $s['intro'] !!}</div>@endif
  <dl class="numbers">@foreach ($s['items'] ?? [] as $i)<div><dt>{{ $i['label'] ?? '' }}</dt><dd>{{ $i['value'] ?? '' }}</dd></div>@endforeach</dl>
  @if (!empty($s['image']))<figure class="photo" style="margin-bottom:24px"><img src="{{ media($s['image']) }}" alt="{{ $s['image_alt'] ?? '' }}" loading="lazy"></figure>@endif
  @if (!empty($s['outro']))<div class="prose">{!! $s['outro'] !!}</div>@endif
</section>
