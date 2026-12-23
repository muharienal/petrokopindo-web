@extends('layout')
@section('title', (string) ($page->meta_title ?: $page->title))
@section('description', (string) ($page->meta_description))
@section('content')
@include('partials.top', ['title' => $page->title, 'summary' => $page->summary, 'image' => $page->hero_image])
<div class="wrap section">
  <div class="tiles">@foreach ($items as $item)@include('partials.tile', ['photo' => $item->data['list_image'] ?? null])@endforeach</div>
</div>
@if ($page->sections)<div class="air"><div class="wrap section narrow">@include('partials.sections', ['sections' => $page->sections])</div></div>@endif
@include('partials.cta', ['cta' => $page->cta])
@endsection
