<section>
  @if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif
  <ul class="people">
    @foreach ($s['items'] ?? [] as $i)<li>@if (!empty($i['image']))<img class="{{ str_contains($i['image'], 'thumbnail-petrokopindo') ? '' : 'face' }}" src="{{ media($i['image']) }}" alt="{{ $i['name'] ?? '' }}" loading="lazy">@endif<strong>{{ $i['name'] ?? '' }}</strong><span>{{ $i['role'] ?? '' }}</span></li>@endforeach
  </ul>
</section>
