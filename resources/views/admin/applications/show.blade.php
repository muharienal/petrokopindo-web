@extends('admin.layout')
@section('title', (string) ($record->name))
@section('content')
<div class="title"><div><p style="margin:0 0 6px"><a href="{{ route('admin.applications.index') }}">Lamaran masuk</a></p><h1>{{ $record->name }}</h1></div><a class="btn" href="{{ route('admin.applications.cv', $record) }}">{{ icon('download', 18) }}Unduh CV</a></div>
<div class="edit"><section class="panel"><dl class="facts">@foreach (['Posisi' => $record->position, 'Email' => $record->email, 'Telepon' => $record->phone, 'Masuk' => $record->created_at->translatedFormat('j F Y, H:i'), 'Pesan' => $record->message] as $k => $v)@if ($v)<dt>{{ $k }}</dt><dd>{{ $v }}</dd>@endif @endforeach</dl></section>
<div><form class="panel" method="post">@csrf @method('put')<div class="fld"><label for="status">Status</label><select id="status" name="status">@foreach (\App\Models\JobApplication::STATUSES as $k => $l)<option value="{{ $k }}" @selected($record->status === $k)>{{ $l }}</option>@endforeach</select></div><div class="fld"><label for="notes">Catatan</label><textarea id="notes" name="notes" rows="5">{{ $record->notes }}</textarea></div><button class="btn">Simpan</button></form>
<form method="post" style="margin-top:16px" data-confirm="Hapus lamaran dan berkas CV-nya?">@csrf @method('delete')<button class="link danger">Hapus lamaran</button></form></div></div>
@endsection
