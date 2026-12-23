@extends('layout')
@section('title', 'Halaman kedaluwarsa')
@section('noindex', '1')
@section('content')
@include('partials.top', ['title' => 'Halaman kedaluwarsa', 'summary' => 'Halaman terbuka terlalu lama. Muat ulang, lalu kirim lagi.', 'image' => null, 'slot' => '<div class="btns"><a class="btn" href="/">Beranda</a><a class="btn btn-line" href="/layanan-pcs">Layanan</a><a class="btn btn-line" href="/cari">Cari</a></div>'])
<div class="section"></div>
@endsection
