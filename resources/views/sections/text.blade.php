@php $img = $s['image'] ?? ''; $wide = !empty($s['wide']); @endphp
@if (!empty($s['heading']) || !empty($s['body']) || $img)
<section class="{{ $wide ? 'wide' : '' }}">
  @if ($img && !$wide)
    <div class="with-image {{ ($index ?? 0) % 2 ? 'flip' : '' }}">
      <div>@if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif<div class="prose">{!! $s['body'] ?? '' !!}</div></div>
      <figure class="photo"><img src="{{ media($img) }}" alt="{{ $s['image_alt'] ?? '' }}" loading="lazy"></figure>
    </div>
  @else
    @if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif
    <div class="prose">{!! $s['body'] ?? '' !!}</div>
    @if ($img)<figure class="photo"><img src="{{ media($img) }}" alt="{{ $s['image_alt'] ?? '' }}" loading="lazy"></figure>@endif
  @endif
</section>
@endif
