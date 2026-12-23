<section>
  @if (!empty($s['image']))<div class="with-image"><div>@endif
  @if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif
  @foreach ($s['items'] ?? [] as $i)<details class="fold"><summary>{{ $i['q'] ?? '' }}{{ icon('chevron-down', 20) }}</summary><div class="prose">{!! $i['a'] ?? '' !!}</div></details>@endforeach
  @if (!empty($s['image']))</div><figure class="photo"><img {!! pic($s['image'], '(max-width:1180px) 92vw, 560px') !!} alt="" loading="lazy"></figure></div>@endif
</section>
@push('head')
<script type="application/ld+json">{!! json_encode(['@@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($s['items'] ?? [])->map(fn ($i) => ['@type' => 'Question', 'name' => $i['q'] ?? '', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($i['a'] ?? '')]])->all()], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
