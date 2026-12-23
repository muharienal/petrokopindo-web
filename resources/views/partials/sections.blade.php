<div class="flow">
@foreach ($sections ?? [] as $s)
  @includeIf('sections.'.($s['type'] ?? ''), ['s' => $s])
@endforeach
</div>
