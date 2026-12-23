@extends('layout')
@section('title', 'Lowongan '.$vacancy->title)
@section('description', (string) ($vacancy->summary))
@section('content')
@include('partials.top', ['title' => $vacancy->title, 'summary' => $vacancy->summary, 'image' => null, 'crumbs' => [['Karier', '/karir']]])
<div class="wrap section two-col">
  <div>
    <dl class="specs" style="margin-top:0">@foreach (['Bidang' => $vacancy->department, 'Lokasi' => $vacancy->location, 'Jenis' => $vacancy->type, 'Batas lamaran' => $vacancy->deadline?->translatedFormat('j F Y')] as $k => $val)@if ($val)<div><dt>{{ $k }}</dt><dd>{{ $val }}</dd></div>@endif @endforeach</dl>
    <div class="prose" style="margin-top:32px">{!! $vacancy->body !!}</div>
    <p class="callout" style="margin-top:36px">PCS tidak memungut biaya apa pun dalam proses rekrutmen. Waspadai pihak yang mengatasnamakan perusahaan.</p>
  </div>
  <div id="formulir" class="form-card">
    <h2 style="font-size:1.6rem;margin-bottom:22px">Kirim lamaran</h2>
    @if (session('sent'))<div class="ok" role="status">{{ session('sent') }}</div>@else
    @include('partials.errors')
    <form class="form" method="post" action="{{ route('apply', $vacancy->slug) }}#formulir" enctype="multipart/form-data" data-once>@csrf @include('partials.trap')
      @include('partials.input', ['name' => 'name', 'label' => 'Nama lengkap', 'required' => true, 'auto' => 'name'])
      @include('partials.input', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true, 'auto' => 'email'])
      @include('partials.input', ['name' => 'phone', 'label' => 'Nomor WhatsApp', 'type' => 'tel', 'required' => true, 'auto' => 'tel'])
      @include('partials.input', ['name' => 'cv', 'label' => 'CV', 'type' => 'file', 'required' => true, 'extra' => 'accept="application/pdf"', 'hint' => 'PDF, maksimal 5 MB'])
      @include('partials.input', ['name' => 'message', 'label' => 'Pesan singkat', 'type' => 'textarea'])
      <button class="btn" type="submit">Kirim lamaran</button>
    </form>@endif
  </div>
</div>
@endsection
