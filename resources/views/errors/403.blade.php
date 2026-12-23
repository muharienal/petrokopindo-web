@extends('layout')
@section('title', 'Akses ditolak')
@section('noindex', '1')
@section('content')
@include('partials.top', ['title' => 'Akses ditolak', 'summary' => 'Akun Anda tidak punya izin untuk membuka halaman ini.', 'image' => null, 'slot' => '<div class="btns"><a class="btn" href="/">Beranda</a><a class="btn btn-line" href="/layanan-pcs">Layanan</a><a class="btn btn-line" href="/cari">Cari</a></div>'])
<div class="section"></div>
@endsection
