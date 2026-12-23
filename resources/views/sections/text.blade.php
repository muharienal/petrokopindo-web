@php $img = $s['image'] ?? ''; $wide = !empty($s['wide']); @endphp
@if (!empty($s['heading']) || !empty($s['body']) || $img)
<section class="{{ $wide ? 'wide' : '' }}">
  @if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif
  @if ($img && !$wide)<div class="with-image"><div class="prose">{!! $s['body'] ?? '' !!}</div><figure><img src="{{ media($img) }}" alt="{{ $s['image_alt'] ?? '' }}" loading="lazy"></figure></div>
  @else<div class="prose">{!! $s['body'] ?? '' !!}</div>@if ($img)<figure><img src="{{ media($img) }}" alt="{{ $s['image_alt'] ?? '' }}" loading="lazy"></figure>@endif
  @endif
</section>
@endif
