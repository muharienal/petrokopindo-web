@extends('admin.layout')
@section('title', (string) ($record->name))
@section('content')
<div class="title"><div><p style="margin:0 0 6px"><a href="{{ route('admin.inquiries.index') }}">Pesan masuk</a></p><h1>{{ $record->name }}</h1></div><div class="actions"><a class="btn" target="_blank" rel="noopener" href="{{ wa_link($record->phone, 'Halo '.$record->name.', kami dari PCS menindaklanjuti '.($record->kind === 'penawaran' ? 'permintaan penawaran' : 'pesan').' Anda.') }}">Balas di WhatsApp</a>@if ($record->email)<a class="btn alt" href="mailto:{{ $record->email }}">Balas lewat email</a>@endif</div></div>
<div class="edit"><section class="panel"><dl class="facts">
@foreach (['Jenis' => ucfirst($record->kind), 'Perusahaan' => $record->company, 'Telepon' => $record->phone, 'Email' => $record->email, 'Layanan' => $record->service, 'Lokasi' => $record->location, 'Jadwal' => $record->schedule, 'Masuk' => $record->created_at->translatedFormat('j F Y, H:i'), 'Isi' => $record->message] as $k => $v)@if ($v)<dt>{{ $k }}</dt><dd>{{ $v }}</dd>@endif @endforeach</dl></section>
<div><form class="panel" method="post">@csrf @method('put')
<div class="fld"><label for="status">Status</label><select id="status" name="status">@foreach (\App\Models\Inquiry::STATUSES as $k => $l)<option value="{{ $k }}" @selected($record->status === $k)>{{ $l }}</option>@endforeach</select></div>
<div class="fld"><label for="notes">Catatan internal</label><textarea id="notes" name="notes" rows="5">{{ $record->notes }}</textarea></div><button class="btn">Simpan</button></form>
<form method="post" style="margin-top:16px" data-confirm="Hapus pesan ini?">@csrf @method('delete')<button class="link danger">Hapus pesan</button></form></div></div>
@endsection
