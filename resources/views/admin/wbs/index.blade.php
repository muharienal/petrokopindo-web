@extends('admin.layout')
@section('title', 'Laporan pelanggaran')
@section('content')
<div class="title"><div><h1>Laporan pelanggaran</h1><p>Hanya akun auditor internal yang bisa membuka halaman ini.</p></div></div>
<div class="tablewrap">@if ($records->isEmpty())<div class="empty">Belum ada laporan.</div>@else
<table><thead><tr><th>Nomor</th><th>Jenis</th><th>Diterima</th><th>Status</th></tr></thead><tbody>@foreach ($records as $r)<tr><td><a class="main-link" href="{{ route('admin.wbs.show', $r) }}">Laporan {{ $r->id }}</a></td><td>{{ $r->category }}</td><td>{{ $r->created_at->translatedFormat('j M Y') }}</td><td><span class="tag {{ ['diterima' => 'new', 'selesai' => 'on'][$r->status] ?? '' }}">{{ \App\Models\WbsReport::STATUSES[$r->status] ?? $r->status }}</span></td></tr>@endforeach</tbody></table>@endif</div>{{ $records->links() }}
@endsection
