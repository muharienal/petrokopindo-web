@extends('layout')
@section('title', (string) ($current ? 'Berita '.$current->name : ($page->meta_title ?: $page->title)))
@section('description', (string) ($page->meta_description))
@if ($q !== '')@section('noindex', '1')@endif
@section('content')
@include('partials.top', ['title' => $page->title, 'summary' => $page->summary, 'image' => $page->hero_image])
<div class="wrap section">
  <div class="head" style="align-items:center">
    <nav class="chips" aria-label="Kategori"><a class="chip" href="{{ $page->url }}" @unless ($current) aria-current="true" @endunless>Semua</a>@foreach ($categories as $c)<a class="chip" href="{{ $page->url }}?kategori={{ $c->slug }}" @if ($current?->id === $c->id) aria-current="true" @endif>{{ $c->name }}</a>@endforeach</nav>
    <form class="search-form" action="{{ $page->url }}">@if ($current)<input type="hidden" name="kategori" value="{{ $current->slug }}">@endif<label class="sr" for="q">Cari artikel</label><input id="q" type="search" name="q" value="{{ $q }}" placeholder="Cari artikel"><button class="btn">Cari</button></form>
  </div>
  @if ($posts->isEmpty())<p class="lead">Tidak ada artikel yang cocok{{ $q !== '' ? " dengan “{$q}”" : '' }}. <a href="{{ $page->url }}">Lihat semua artikel</a></p>
  @else<div class="posts">@foreach ($posts as $post)@include('partials.post', ['tag' => 'h2'])@endforeach</div>{{ $posts->links() }}@endif
</div>
@if ($page->sections && ! $current && $q === '' && $posts->onFirstPage())<div class="air"><div class="wrap section">@include('partials.sections', ['sections' => $page->sections])</div></div>@endif
@include('partials.cta', ['cta' => $page->cta])
@endsection
