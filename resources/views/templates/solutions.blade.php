@extends('layout')
@section('title', (string) ($page->meta_title ?: $page->title))
@section('description', (string) ($page->meta_description))
@section('content')
@include('partials.top', ['title' => $page->title, 'summary' => $page->summary, 'image' => $page->hero_image])
<div class="wrap section">
  <div class="rows">@foreach ($items as $i)<a class="row" href="{{ $i->url }}"><img src="{{ media($i->image) }}" alt="" loading="lazy"><div><h2>{{ $i->title }}</h2><p>{{ $i->summary }}</p></div></a>@endforeach</div>
</div>
@if ($page->sections)<div class="mist"><div class="wrap section" style="max-width:920px">@include('partials.sections', ['sections' => $page->sections])</div></div>@endif
@include('partials.cta', ['cta' => $page->cta])
@endsection
