@extends('layout')
@section('title', 'Halaman tidak ditemukan')
@section('noindex', '1')
@section('content')
@include('partials.top', ['title' => 'Halaman tidak ditemukan', 'summary' => 'Alamatnya mungkin berubah setelah situs ini diperbarui. Tanyakan ke Asisten PCS, atau mulai dari salah satu halaman ini.', 'image' => null, 'slot' => '<div class="btns"><a class="btn btn-white" href="/">Beranda</a><a class="btn btn-glass" href="/layanan-pcs">Layanan</a><a class="btn btn-glass" href="/hubungi-pcs">Tanya PCS</a></div>'])
@endsection
