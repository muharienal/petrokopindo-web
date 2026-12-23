@extends('layout')
@section('title', 'Terlalu banyak permintaan')
@section('noindex', '1')
@section('content')
@include('partials.top', ['title' => 'Terlalu banyak permintaan', 'summary' => 'Tunggu sebentar, lalu coba lagi.', 'image' => null, 'slot' => '<div class="btns"><a class="btn btn-white" href="/">Beranda</a><a class="btn btn-glass" href="/layanan-pcs">Layanan</a><a class="btn btn-glass" href="/cari">Cari</a></div>'])
<div style="height:12px"></div>
@endsection
