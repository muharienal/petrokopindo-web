{{-- $title, $summary, $image, $crumbs = [[label, url]] --}}
@php $crumbs ??= []; @endphp
<div class="top {{ empty($image) ? 'top-plain' : '' }}">
  <div class="wrap top-grid">
    <div class="top-text">
      <nav class="crumbs" aria-label="Jejak halaman"><ol><li><a href="/">Beranda</a></li>@foreach ($crumbs as [$label, $url])<li><a href="{{ $url }}">{{ $label }}</a></li>@endforeach</ol></nav>
      <h1>{{ $title }}</h1>
      @if (!empty($summary))<p class="lead">{{ $summary }}</p>@endif
      {!! $slot ?? '' !!}
    </div>
  </div>
  @if (!empty($image))<div class="top-photo"><img src="{{ media($image) }}" alt="" fetchpriority="high"></div>@endif
</div>
@push('head')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => collect([['Beranda', '/'], ...$crumbs, [$title, '/'.request()->path()]])->values()->map(fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => url($c[1])])->all()], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
