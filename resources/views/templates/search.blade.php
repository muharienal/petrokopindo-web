@extends('layout')
@section('title', 'Cari')
@section('noindex', '1')
@section('content')
@include('partials.top', ['title' => 'Cari di situs PCS', 'summary' => null, 'image' => null, 'plain' => true, 'slot' => '<form class="search-form" action="/cari" style="margin-top:24px"><label class="sr" for="q">Kata kunci</label><input id="q" type="search" name="q" value="'.e($q).'" placeholder="Contoh: forklift, gudang Lampung" autofocus><button class="btn btn-white">Cari</button></form>'])
<div class="wrap section" style="max-width:940px">
  @if (mb_strlen($q) >= 2)
    @if ($pages->isEmpty() && $posts->isEmpty())<p class="lead">Tidak ada hasil untuk “{{ $q }}”. Coba kata yang lebih umum, atau <a href="/hubungi-pcs">tanyakan ke tim PCS</a>.</p>@endif
    @if ($pages->isNotEmpty())<h2 style="font-size:1.5rem">Halaman dan unit</h2><ul class="results" style="margin-bottom:48px">@foreach ($pages as $p)<li><a href="{{ $p->url }}">{{ $p->title }}</a><p>{{ $p->summary }}</p></li>@endforeach</ul>@endif
    @if ($posts->isNotEmpty())<h2 style="font-size:1.5rem">Artikel</h2><ul class="results">@foreach ($posts as $p)<li><a href="{{ $p->url }}">{{ $p->title }}</a><p>{{ $p->excerpt }}</p></li>@endforeach</ul>@endif
  @else<p class="lead">Ketik minimal dua huruf.</p>@endif
</div>
@endsection
