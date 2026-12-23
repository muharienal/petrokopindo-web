@php $photos = 0; @endphp
<div class="flow">
@foreach ($sections ?? [] as $s)
  @php $index = ($s['type'] ?? '') === 'text' && !empty($s['image']) && empty($s['wide']) ? $photos++ : 0; @endphp
  @includeIf('sections.'.($s['type'] ?? ''), ['s' => $s, 'index' => $index])
@endforeach
</div>
