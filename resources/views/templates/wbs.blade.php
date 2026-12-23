@extends('layout')
@section('title', (string) ($page->meta_title ?: $page->title))
@section('description', (string) ($page->meta_description))
@section('content')
@include('partials.top', ['title' => $page->title, 'summary' => $page->summary, 'image' => $page->hero_image, 'crumbs' => [['Perusahaan', '/profil-pcs']], 'slot' => '<div class="btns"><a class="btn btn-white" href="'.ask_url('Lapor pelanggaran').'">Buat laporan</a><a class="btn btn-glass" href="'.ask_url('Lacak laporan').'">Lacak laporan</a></div>'])
<div class="wrap section two-col">
  <div>@include('partials.sections', ['sections' => $page->sections])</div>
  <aside class="aside">
    <div class="contact-box">
      <h2>Lapor lewat asisten</h2>
      <p>Asisten PCS memandu Anda langkah demi langkah. Laporan dienkripsi, hanya bisa dibuka auditor internal, dan nama boleh dikosongkan.</p>
      <a class="btn btn-sm" href="{{ ask_url('Lapor pelanggaran') }}">Buat laporan</a>
      <a class="btn btn-line btn-sm" href="{{ ask_url('Lacak laporan') }}">Lacak laporan</a>
    </div>
  </aside>
</div>
@endsection
