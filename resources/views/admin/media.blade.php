@extends('admin.layout')
@section('title', 'Gambar')
@section('content')
<div class="title"><div><h1>Gambar</h1><p>JPG, PNG, atau WebP sampai 15 MB. Gambar otomatis diperkecil dan diubah ke WebP supaya situs tetap cepat.</p></div>
<form method="post" enctype="multipart/form-data" action="{{ route('admin.media.store') }}">@csrf<label class="btn">{{ icon('upload', 18) }}Unggah gambar<input id="quick-upload" type="file" name="file" accept="image/jpeg,image/png,image/webp" hidden></label></form></div>
<form class="search"><input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau keterangan" aria-label="Cari"><button class="btn alt">Cari</button></form>
@if ($records->isEmpty())<div class="panel empty">Tidak ada gambar yang cocok.</div>@endif
<div class="media">@foreach ($records as $m)<article><img src="{{ media($m->path) }}" alt="{{ $m->alt }}" loading="lazy"><div><small>{{ $m->path }}<br>{{ $m->width }} × {{ $m->height }}, {{ number_format($m->size / 1024, 0, ',', '.') }} KB</small>
<form method="post" action="{{ route('admin.media.update', $m) }}">@csrf @method('put')<input type="text" name="alt" value="{{ $m->alt }}" aria-label="Keterangan gambar" placeholder="Keterangan gambar"><div class="actions" style="margin-top:8px"><button class="btn alt sm">Simpan</button></div></form>
<form method="post" action="{{ route('admin.media.destroy', $m) }}" data-confirm="Hapus gambar ini?">@csrf @method('delete')<button class="link danger">Hapus</button></form></div></article>@endforeach</div>
{{ $records->links() }}
@endsection
