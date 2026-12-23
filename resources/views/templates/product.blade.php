@extends('layout')
@section('title', (string) ($page->meta_title ?: $page->title))
@section('description', (string) ($page->meta_description))
@section('image', (string) (media($page->image)))
@php
    $d = $page->data ?? [];
    $isCut = fn ($img) => (bool) preg_match('/forklift-\d+-ton-petrokopindo\.webp$/', (string) $img);
    $photos = collect([['image' => $page->image, 'alt' => $page->title]])->concat($d['gallery'] ?? [])->filter(fn ($p) => !empty($p['image']))->unique('image')->take(4)->values();
    $first = setting('whatsapp', [])[0] ?? null;
@endphp
@section('content')
<div class="product-top"><div class="wrap product">
  <div>
    <nav class="crumbs dark" aria-label="Jejak halaman"><ol><li><a href="/">Beranda</a></li><li><a href="/layanan-pcs/persewaan-alat-berat">Persewaan alat berat</a></li><li><a href="/katalog-sewa-alat-berat">Katalog</a></li></ol></nav>
    <img class="main-img {{ $isCut($photos[0]['image'] ?? '') ? '' : 'photo' }}" src="{{ media($photos[0]['image'] ?? '') }}" alt="{{ $page->title }}">
    @if ($photos->count() > 1)<div class="thumbs">@foreach ($photos as $p)<button type="button" data-src="{{ media($p['image']) }}" data-alt="{{ $p['alt'] ?? '' }}" data-photo="{{ $isCut($p['image']) ? 0 : 1 }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-label="Foto {{ $loop->iteration }}"><img src="{{ media($p['image']) }}" alt="" loading="lazy"></button>@endforeach</div>@endif
  </div>
  <div style="padding-top:8px">
    <h1>{{ $page->title }}</h1>
    <p class="lead">{{ $page->summary }}</p>
    @if (!empty($d['specs']))<dl class="specs">@foreach ($d['specs'] as $s)<div><dt>{{ $s['label'] }}</dt><dd>{{ $s['value'] }}</dd></div>@endforeach</dl>@endif
    <div class="btns"><a class="btn" href="/minta-penawaran?layanan={{ rawurlencode($page->title) }}">Minta penawaran</a>@if ($first)<a class="btn btn-line" href="{{ wa_link($first['number'], 'Halo '.$first['name'].', saya ingin menanyakan '.$page->title.'.') }}" target="_blank" rel="noopener">{{ icon('message-circle', 20) }}WhatsApp</a>@endif</div>
    @if (!empty($d['terms']))<div class="terms"><h2>Ketentuan sewa</h2><div class="prose"><ul>@foreach ($d['terms'] as $t)<li>{{ $t['text'] }}</li>@endforeach</ul></div></div>@endif
  </div>
</div></div>
<div class="wrap section narrow" style="padding-top:56px">@include('partials.sections', ['sections' => $page->sections])</div>
@if ($related->isNotEmpty())<section class="section air"><div class="wrap"><div class="head"><h2>Unit lain</h2><a class="more" href="/katalog-sewa-alat-berat">Buka katalog</a></div><div class="units" style="margin-top:0">@foreach ($related as $unit)@include('partials.unit')@endforeach</div></div></section>@endif
@include('partials.cta', ['cta' => $page->cta, 'service' => $page->title])
@endsection
