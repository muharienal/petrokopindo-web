@extends('admin.layout')
@section('title', 'Ringkasan')
@section('content')
<div class="title"><div><h1>Ringkasan</h1></div><div class="actions"><a class="btn alt" href="{{ route('admin.resource.edit', ['halaman', \App\Models\Page::where('path', '/')->value('id')]) }}">Ubah beranda</a><a class="btn" href="{{ route('admin.resource.create', 'artikel') }}">{{ icon('plus', 18) }}Tulis artikel</a></div></div>
<div class="board">
  <a href="{{ route('admin.resource.index', 'pertanyaan') }}"><strong>{{ $counts['questions'] }}</strong>Pertanyaan belum terjawab</a>
  <a href="{{ route('admin.resource.index', 'asisten') }}"><strong>{{ $counts['topics'] }}</strong>Jawaban asisten</a>
  <a href="{{ route('admin.resource.index', 'lowongan') }}"><strong>{{ $counts['vacancies'] }}</strong>Lowongan dibuka</a>
  <a href="{{ route('admin.resource.index', 'artikel') }}"><strong>{{ $counts['posts'] }}</strong>Artikel terbit</a>
  <a href="{{ route('admin.resource.index', 'halaman') }}"><strong>{{ $counts['pages'] }}</strong>Halaman terbit</a>
</div>
<div class="cols">
  <section class="panel"><h2>Belum bisa dijawab asisten</h2>
    @if ($questions->isEmpty())<p class="empty">Belum ada. Pertanyaan pengunjung yang belum terjawab akan muncul di sini.</p>
    @else<ul class="lines">@foreach ($questions as $q)<li><a href="{{ route('admin.resource.index', 'pertanyaan') }}">{{ $q->question }}</a><span>{{ $q->hits }} kali</span></li>@endforeach</ul>@endif
  </section>
  <section class="panel"><h2>Artikel paling dibaca</h2><ul class="lines">@foreach ($popular as $p)<li><a href="{{ route('admin.resource.edit', ['artikel', $p->id]) }}">{{ $p->title }}</a><span>{{ number_format($p->views, 0, ',', '.') }}</span></li>@endforeach</ul></section>
</div>
@endsection
