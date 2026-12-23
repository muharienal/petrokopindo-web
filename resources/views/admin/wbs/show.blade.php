@extends('admin.layout')
@section('title', 'Laporan '.$record->id)
@section('content')
<div class="title"><div><p style="margin:0 0 6px"><a href="{{ route('admin.wbs.index') }}">Laporan pelanggaran</a></p><h1>Laporan {{ $record->id }}</h1></div></div>
<div class="edit"><section class="panel"><dl class="facts">@foreach (['Jenis' => $record->category, 'Apa yang terjadi' => $record->what, 'Pihak terlibat' => $record->who, 'Waktu' => $record->when, 'Lokasi' => $record->where, 'Kronologi' => $record->how, 'Alasan' => $record->why, 'Nama pelapor' => $record->reporter ?: 'Anonim', 'Kontak pelapor' => $record->contact] as $k => $v)@if ($v)<dt>{{ $k }}</dt><dd>{{ $v }}</dd>@endif @endforeach
@if ($record->files)<dt>Lampiran</dt><dd>@foreach ($record->files as $i => $f)<a href="{{ route('admin.wbs.file', [$record, $i]) }}">Berkas {{ $i + 1 }} ({{ strtoupper(pathinfo($f['path'], PATHINFO_EXTENSION)) }})</a><br>@endforeach</dd>@endif</dl></section>
<form class="panel" method="post">@csrf @method('put')<div class="fld"><label for="status">Status</label><select id="status" name="status">@foreach (\App\Models\WbsReport::STATUSES as $k => $l)<option value="{{ $k }}" @selected($record->status === $k)>{{ $l }}</option>@endforeach</select></div>
<div class="fld"><label for="response">Tanggapan untuk pelapor</label><textarea id="response" name="response" rows="5">{{ $record->response }}</textarea><p class="help">Terlihat saat pelapor melacak dengan kodenya.</p></div>
<div class="fld"><label for="notes">Catatan internal</label><textarea id="notes" name="notes" rows="5">{{ $record->notes }}</textarea><p class="help">Tidak terlihat oleh pelapor.</p></div><button class="btn">Simpan</button></form></div>
@endsection
