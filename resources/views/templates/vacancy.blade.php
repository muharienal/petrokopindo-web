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
  <aside class="contact-box">
    <h2>Tertarik dengan posisi ini?</h2>
    <p>Asisten PCS menjelaskan cara melamar dan berkas yang perlu dikirim.</p>
    <a class="btn btn-sm" href="{{ ask_url('Cara melamar posisi '.$vacancy->title) }}">Cara melamar</a>
  </aside>
</div>
@endsection
