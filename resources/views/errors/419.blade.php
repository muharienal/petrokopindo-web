@extends('layout')
@section('title', 'Halaman kedaluwarsa')
@section('noindex', '1')
@section('content')
@include('partials.top', ['title' => 'Halaman kedaluwarsa', 'summary' => 'Halaman terbuka terlalu lama. Muat ulang, lalu kirim lagi.', 'image' => null, 'slot' => '<div class="btns"><a class="btn btn-white" href="/">Beranda</a><a class="btn btn-glass" href="/layanan-pcs">Layanan</a><a class="btn btn-glass" href="/cari">Cari</a></div>'])
<div style="height:12px"></div>
@endsection
