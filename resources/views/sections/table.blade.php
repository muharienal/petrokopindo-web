@php $third = !empty($s['col3']) || collect($s['items'] ?? [])->contains(fn ($i) => !empty($i['c3'])); @endphp
<section>
  @if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif
  @if (!empty($s['intro']))<div class="prose">{!! $s['intro'] !!}</div>@endif
  <div class="table-scroll" tabindex="0" role="region" aria-label="{{ $s['heading'] ?: 'Tabel' }}">
    <table class="data">
      <thead><tr><th scope="col">{{ $s['col1'] ?? '' }}</th><th scope="col">{{ $s['col2'] ?? '' }}</th>@if ($third)<th scope="col">{{ $s['col3'] ?? '' }}</th>@endif</tr></thead>
      <tbody>@foreach ($s['items'] ?? [] as $i)<tr><th scope="row">{{ $i['c1'] ?? '' }}</th><td>{{ $i['c2'] ?? '' }}</td>@if ($third)<td>{{ $i['c3'] ?? '' }}</td>@endif</tr>@endforeach</tbody>
    </table>
  </div>
  @if (!empty($s['outro']))<div class="prose after">{!! $s['outro'] !!}</div>@endif
</section>
