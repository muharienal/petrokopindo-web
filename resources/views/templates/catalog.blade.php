@extends('layout')
@section('title', (string) ($page->meta_title ?: $page->title))
@section('description', (string) ($page->meta_description))
@php $cats = $products->map(fn ($p) => $p->data['category'] ?? '')->filter()->unique()->values(); @endphp
@section('content')
@include('partials.top', ['title' => $page->title, 'summary' => $page->summary, 'image' => $page->hero_image, 'crumbs' => [['Layanan', '/layanan-pcs'], ['Persewaan alat berat', '/layanan-pcs/persewaan-alat-berat']]])
<div class="wrap section">
  <div class="head" style="margin-bottom:0"><div class="chips" role="group" aria-label="Saring jenis alat"><button class="chip" data-filter="" aria-pressed="true">Semua</button>@foreach ($cats as $c)<button class="chip" data-filter="{{ $c }}" aria-pressed="false">{{ $c }}</button>@endforeach</div><p id="unit-count" role="status">{{ $products->count() }} unit</p></div>
  <div class="units">@foreach ($products as $unit)@include('partials.unit', ['tag' => 'h2'])@endforeach</div>
</div>
@include('partials.picker')
@if ($page->sections)<div class="air"><div class="wrap section">@include('partials.sections', ['sections' => $page->sections])</div></div>@endif
@include('partials.cta', ['cta' => $page->cta, 'service' => 'Persewaan Alat Berat'])
@endsection
