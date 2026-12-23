@extends('admin.layout')
@section('title', 'Lamaran masuk')
@section('content')
<div class="title"><div><h1>Lamaran masuk</h1></div></div>
<nav class="filters"><a href="{{ route('admin.applications.index') }}" @unless ($status) aria-current="true" @endunless>Semua</a>@foreach (\App\Models\JobApplication::STATUSES as $k => $l)<a href="?status={{ $k }}" @if ($status === $k) aria-current="true" @endif>{{ $l }}</a>@endforeach</nav>
<div class="tablewrap">@if ($records->isEmpty())<div class="empty">Belum ada lamaran.</div>@else
<table><thead><tr><th>Pelamar</th><th>Posisi</th><th>Masuk</th><th>Status</th></tr></thead><tbody>@foreach ($records as $r)<tr><td><a class="main-link" href="{{ route('admin.applications.show', $r) }}">{{ $r->name }}</a></td><td>{{ $r->position }}</td><td>{{ $r->created_at->translatedFormat('j M Y') }}</td><td><span class="tag {{ ['baru' => 'new', 'diterima' => 'on'][$r->status] ?? '' }}">{{ \App\Models\JobApplication::STATUSES[$r->status] ?? $r->status }}</span></td></tr>@endforeach</tbody></table>@endif</div>{{ $records->links() }}
@endsection
