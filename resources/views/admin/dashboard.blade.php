@extends('admin.layout')
@section('title', 'Ringkasan')
@section('content')
<div class="title"><div><h1>Ringkasan</h1></div><div class="actions"><a class="btn alt" href="{{ route('admin.resource.edit', ['halaman', \App\Models\Page::where('path', '/')->value('id')]) }}">Ubah beranda</a><a class="btn" href="{{ route('admin.resource.create', 'artikel') }}">{{ icon('plus', 18) }}Tulis artikel</a></div></div>
<div class="board">
  <a href="{{ route('admin.inquiries.index', ['status' => 'baru']) }}"><strong>{{ $counts['inquiries'] }}</strong>Pesan baru</a>
  <a href="{{ Gate::allows('manage') ? route('admin.applications.index') : route('admin.resource.index', 'lowongan') }}"><strong>{{ $counts['applications'] }}</strong>Lamaran baru</a>
  <a href="{{ route('admin.resource.index', 'lowongan') }}"><strong>{{ $counts['vacancies'] }}</strong>Lowongan dibuka</a>
  <a href="{{ route('admin.resource.index', 'artikel') }}"><strong>{{ $counts['posts'] }}</strong>Artikel terbit</a>
  <a href="{{ route('admin.resource.index', 'halaman') }}"><strong>{{ $counts['pages'] }}</strong>Halaman terbit</a>
</div>
<div class="cols">
  <section class="panel"><h2>Pesan terbaru</h2>
    @if ($inquiries->isEmpty())<p class="empty">Belum ada pesan. Kiriman dari formulir kontak dan penawaran akan muncul di sini.</p>
    @else<ul class="lines">@foreach ($inquiries as $i)<li><div><a href="{{ route('admin.inquiries.show', $i) }}">{{ $i->name }}{{ $i->company ? ', '.$i->company : '' }}</a><br>{{ $i->service ?: \Illuminate\Support\Str::limit($i->message, 70) }}</div><span>{{ $i->created_at->diffForHumans() }}</span></li>@endforeach</ul>@endif
  </section>
  <section class="panel"><h2>Artikel paling dibaca</h2><ul class="lines">@foreach ($popular as $p)<li><a href="{{ route('admin.resource.edit', ['artikel', $p->id]) }}">{{ $p->title }}</a><span>{{ number_format($p->views, 0, ',', '.') }}</span></li>@endforeach</ul></section>
</div>
@endsection
