@extends('layout')
@section('title', 'Halaman tidak ditemukan')
@section('noindex', '1')
@section('content')
@include('partials.top', ['title' => 'Halaman tidak ditemukan', 'summary' => 'Alamatnya mungkin berubah setelah situs ini diperbarui. Coba cari, atau mulai dari salah satu halaman ini.', 'image' => null, 'slot' => '<div class="btns"><a class="btn" href="/">Beranda</a><a class="btn btn-line" href="/layanan-pcs">Layanan</a><a class="btn btn-line" href="/cari">Cari</a></div>'])
<div class="section"></div>
@endsection
