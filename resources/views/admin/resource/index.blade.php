@extends('admin.layout')
@section('title', (string) ($resource->label))
@section('content')
<div class="title"><div><h1>{{ $resource->label }}</h1>@if ($resource->intro)<p>{{ $resource->intro }}</p>@endif</div>@if ($resource->canCreate)<a class="btn" href="{{ route('admin.resource.create', $resource->key) }}">{{ icon('plus', 18) }}Tambah {{ $resource->singular }}</a>@endif</div>
@if ($records->total() > 10 || $q !== '')<form class="search"><input type="search" name="q" value="{{ $q }}" placeholder="Cari" aria-label="Cari"><button class="btn alt">Cari</button></form>@endif
<div class="tablewrap">
@if ($records->isEmpty())<div class="empty">{{ $q !== '' ? 'Tidak ada yang cocok dengan “'.$q.'”.' : 'Belum ada '.$resource->singular.'.' }}</div>
@else
<table><thead><tr>@foreach (array_keys($resource->columns()) as $c)<th scope="col">{{ $c }}</th>@endforeach<th scope="col" aria-label="Tindakan"></th></tr></thead><tbody>
@foreach ($records as $r)<tr>
  @foreach ($resource->columns() as $name => $col)
    @php $v = is_callable($col) && !is_string($col) ? $col($r) : $r->{$col}; @endphp
    <td>
      @if ($loop->first || ($loop->index === 1 && is_array($resource->columns()['Logo'] ?? null)))
        <a class="main-link" href="{{ route('admin.resource.edit', [$resource->key, $r->getKey()]) }}">@if (is_array($v))<img src="{{ media($v['image']) }}" alt="{{ $resource->title($r) }}">@else{{ $v }}@endif</a>
      @elseif (is_bool($v))<span class="tag {{ $v ? 'on' : '' }}">{{ $v ? 'Terbit' : 'Draf' }}</span>
      @elseif ($name === 'Status')<span class="tag {{ in_array($v, ['Terbit', 'Aktif']) ? 'on' : '' }}">{{ $v }}</span>
      @elseif ($v instanceof \DateTimeInterface){{ $v->translatedFormat('j M Y') }}
      @else{{ \Illuminate\Support\Str::limit((string) $v, 70) }}@endif
    </td>
  @endforeach
  <td>@if ($url = $resource->publicUrl($r))<a href="{{ $url }}" target="_blank" aria-label="Lihat {{ $resource->title($r) }} di situs">{{ icon('external-link', 17) }}</a>@endif</td>
</tr>@endforeach
</tbody></table>@endif
</div>
{{ $records->links() }}
@endsection
