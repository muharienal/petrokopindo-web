@extends('admin.layout')
@section('title', 'Pesan masuk')
@section('content')
<div class="title"><div><h1>Pesan masuk</h1><p>Kiriman dari formulir kontak dan permintaan penawaran.</p></div><a class="btn alt" href="{{ route('admin.inquiries.export') }}">{{ icon('download', 18) }}Unduh CSV</a></div>
<nav class="filters"><a href="{{ route('admin.inquiries.index') }}" @unless ($status) aria-current="true" @endunless>Semua</a>@foreach (\App\Models\Inquiry::STATUSES as $k => $l)<a href="?status={{ $k }}" @if ($status === $k) aria-current="true" @endif>{{ $l }}</a>@endforeach</nav>
<form class="search">@if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif<input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, perusahaan, atau telepon" aria-label="Cari"><button class="btn alt">Cari</button></form>
<div class="tablewrap">@if ($records->isEmpty())<div class="empty">Belum ada pesan.</div>@else
<table><thead><tr><th>Pengirim</th><th>Jenis</th><th>Layanan</th><th>Masuk</th><th>Status</th></tr></thead><tbody>
@foreach ($records as $r)<tr><td><a class="main-link" href="{{ route('admin.inquiries.show', $r) }}">{{ $r->name }}</a>@if ($r->company)<br>{{ $r->company }}@endif</td><td>{{ ucfirst($r->kind) }}</td><td>{{ $r->service }}</td><td>{{ $r->created_at->translatedFormat('j M Y, H:i') }}</td><td><span class="tag {{ ['baru' => 'new', 'selesai' => 'on'][$r->status] ?? '' }}">{{ \App\Models\Inquiry::STATUSES[$r->status] ?? $r->status }}</span></td></tr>@endforeach
</tbody></table>@endif</div>{{ $records->links() }}
@endsection
