{{-- $title, $summary, $image, $crumbs = [[label, url]] --}}
@php $crumbs ??= []; @endphp
@php $image = ($image ?? null) ?: setting('header_image'); @endphp
<div class="cover">
  <canvas class="mesh" data-mesh="light" aria-hidden="true"></canvas>
  <div class="wrap cover-grid">
    <div class="cover-text">
      <nav class="crumbs" aria-label="Jejak halaman"><ol><li><a href="/">Beranda</a></li>@foreach ($crumbs as [$label, $url])<li><a href="{{ $url }}">{{ $label }}</a></li>@endforeach</ol></nav>
      <h1>{{ $title }}</h1>
      @if (!empty($summary))<p>{{ $summary }}</p>@endif
      {!! $slot ?? '' !!}
    </div>
    @if ($image)<div class="cover-photo"><img src="{{ media($image) }}" alt="" fetchpriority="high"></div>@endif
  </div>
</div>
@push('head')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => collect([['Beranda', '/'], ...$crumbs, [$title, '/'.request()->path()]])->values()->map(fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => url($c[1])])->all()], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
