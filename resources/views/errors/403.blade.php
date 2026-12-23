@extends('layout')
@section('title', 'Akses ditolak')
@section('noindex', '1')
@section('content')
@include('partials.top', ['title' => 'Akses ditolak', 'summary' => 'Akun Anda tidak punya izin untuk membuka halaman ini.', 'image' => null, 'slot' => '<div class="btns"><a class="btn btn-white" href="/">Beranda</a><a class="btn btn-glass" href="/layanan-pcs">Layanan</a><a class="btn btn-glass" href="/cari">Cari</a></div>'])
<div style="height:12px"></div>
@endsection
