@extends('layout')
@section('title', (string) ($page->meta_title ?: $page->title))
@section('description', (string) ($page->meta_description))
@section('content')
@include('partials.top', ['title' => $page->title, 'summary' => $page->summary, 'image' => null])
<div class="wrap section">
  @foreach ($documents as $category => $items)
    <section @unless ($loop->first) style="margin-top:64px" @endunless>
      <div class="head" style="margin-bottom:24px"><h2>{{ $category }}</h2></div>
      <div class="docs">@foreach ($items as $doc)<article class="doc"><img class="{{ str_contains((string) $doc->image, 'logo') ? 'contain' : '' }}" src="{{ media($doc->image ?: setting('logo')) }}" alt="" loading="lazy"><div><h3>{{ $doc->title }}</h3><p>{{ $doc->description }}</p><a class="more" href="{{ route('download', $doc) }}" target="_blank">Buka {{ strtoupper(pathinfo($doc->file, PATHINFO_EXTENSION)) }}@if (is_file($f = public_path('documents/'.$doc->file))) ({{ number_format(filesize($f) / 1048576, 1, ',', '.') }} MB)@endif</a></div></article>@endforeach</div>
    </section>
  @endforeach
  @if ($page->sections)<div style="margin-top:64px;max-width:820px">@include('partials.sections', ['sections' => $page->sections])</div>@endif
</div>
@include('partials.cta', ['cta' => $page->cta])
@endsection
