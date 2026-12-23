<section class="callout">
  @if (!empty($s['image']))<img {!! pic($s['image'], '(max-width:760px) 90vw, 400px') !!} alt="" loading="lazy">@endif
  @if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif
  <div class="prose">{!! $s['body'] ?? '' !!}</div>
  @if (!empty($s['button_label']) && !empty($s['button_url']))<a class="btn" href="{{ $s['button_url'] }}" @if (str_starts_with($s['button_url'], 'http')) target="_blank" rel="noopener" @endif>{{ $s['button_label'] }}</a>@endif
</section>
