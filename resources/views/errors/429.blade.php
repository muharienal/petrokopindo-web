@extends('layout')
@section('title', 'Terlalu banyak permintaan')
@section('noindex', '1')
@section('content')
@include('partials.top', ['title' => 'Terlalu banyak permintaan', 'summary' => 'Tunggu sebentar, lalu coba lagi.', 'image' => null, 'slot' => '<div class="btns"><a class="btn" href="/">Beranda</a><a class="btn btn-line" href="/layanan-pcs">Layanan</a><a class="btn btn-line" href="/cari">Cari</a></div>'])
<div class="section"></div>
@endsection
