@extends('layout')
@section('title', (string) ($page->meta_title))
@section('description', (string) ($page->meta_description))
@php $d = $page->data ?? []; $stages = $d['stages'] ?? []; @endphp
@push('head')
<script type="application/ld+json">{!! json_encode(['@@context' => 'https://schema.org', '@type' => 'Organization', 'name' => setting('site_name'), 'alternateName' => 'PCS', 'url' => url('/'), 'logo' => url(media(setting('logo'))), 'foundingDate' => '1990-04-18', 'telephone' => setting('phone'), 'email' => setting('email'), 'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Jl. Raya Roomo No. 242', 'addressLocality' => 'Gresik', 'addressRegion' => 'Jawa Timur', 'postalCode' => '61151', 'addressCountry' => 'ID'], 'sameAs' => array_values(array_filter([setting('instagram'), setting('youtube'), setting('facebook'), setting('linkedin')]))], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
@section('content')
@php
    // Foto usaha baru diunduh saat dibutuhkan, supaya halaman cepat terbuka
    $later = fn ($img) => str_replace(['srcset="', 'src="'], ['data-set="', 'data-src="'], (string) pic($img, '(max-width:900px) 240vw, 100vw'));
    $slides = $services->take(6)->values();
@endphp
<section class="hero" data-hero aria-label="Usaha PCS">
  <div class="slides">
    <div class="slide on"><div>@if (!empty($d['hero_image']))<img {!! pic($d['hero_image'], '(max-width:900px) 240vw, 100vw') !!} alt="Gedung PCS di Roomo, Gresik, dilihat dari udara" fetchpriority="high">@endif</div></div>
    @foreach ($slides as $item)<div class="slide"><div><img {!! $later($item->hero_image ?: $item->image) !!} alt=""></div></div>@endforeach
  </div>
  <div class="wrap hero-text">
    <div class="on">
      <h1 data-words>{{ $d['hero_title'] ?? $page->title }}</h1>
      <p>{{ $d['hero_text'] ?? '' }}</p>
      <div class="btns">
        @if (!empty($d['cta1_label']))<a class="btn btn-white" href="{{ $d['cta1_url'] ?: '/layanan-pcs' }}">{{ $d['cta1_label'] }}</a>@endif
        @if (!empty($d['cta2_label']))<a class="btn btn-glass" href="{{ $d['cta2_url'] ?: '/hubungi-pcs' }}">{{ $d['cta2_label'] }}</a>@endif
      </div>
    </div>
    @foreach ($slides as $item)
      <div><h2 data-words>{{ $item->title }}</h2><p>{{ $item->summary }}</p><div class="btns"><a class="btn btn-white" href="{{ $item->url }}">Lihat layanan</a><a class="btn btn-glass" href="/minta-penawaran?layanan={{ rawurlencode($item->title) }}">Minta penawaran</a></div></div>
    @endforeach
  </div>
  <span class="tick" aria-hidden="true"></span>
  <div class="wrap rail" role="group" aria-label="Pilih usaha">
    @foreach ($slides as $item)<button type="button">{{ icon($item->icon, 32) }}{{ $item->title }}<i></i></button>@endforeach
    <button class="hold-btn" type="button" aria-pressed="false" aria-label="Hentikan pergantian foto"></button>
  </div>
</section>

<section class="section">
  <div class="wrap about">
    <div>
      <h2>{{ $d['intro_title'] ?? '' }}</h2>
      <p class="statement" data-fill>{{ $d['intro_text'] ?? '' }}</p>
      <a class="btn btn-line" href="/profil-pcs">Profil Petrokopindo</a>
    </div>
    @if (!empty($d['intro_image']))<div class="about-photo"><img {!! pic($d['intro_image'], '(max-width:900px) 92vw, 520px') !!} alt="Insan PCS, gedung PCS, dan armada alat berat" loading="lazy"></div>@endif
  </div>
  @if (!empty($d['stats']))<dl class="wrap figures">@foreach ($d['stats'] as $st)<div><dt>{{ $st['label'] }}</dt><dd data-count>{{ $st['value'] }}</dd></div>@endforeach</dl>@endif
</section>

@if ($solutions->isNotEmpty())
<section class="solutions section">
  <div class="wrap head"><h2>{{ ($d['solution_title'] ?? '') ?: 'Solusi untuk pekerjaan Anda' }}</h2><a class="more" href="/solusi-industri">Semua solusi</a></div>
  <ul class="wrap panels" data-panels style="--n:{{ $solutions->count() }}">
    @foreach ($solutions as $item)
      <li class="panel {{ $loop->first ? 'on' : 'next' }}" style="--i:{{ $loop->index }}">
        <img {!! pic($item->hero_image ?: $item->image, '(max-width:900px) 80vw, 800px') !!} alt="" loading="lazy">
        <button type="button" aria-expanded="{{ $loop->first ? 'true' : 'false' }}"><span>{{ $item->title }}</span></button>
        <div class="panel-text"><h3>{{ $item->title }}</h3><p>{{ $item->summary }}</p><a class="btn btn-white" href="{{ $item->url }}">Pelajari</a></div>
      </li>
    @endforeach
  </ul>
</section>
@endif

@if ($stages)
@php
    $n = count($stages);
    $px = fn ($i) => $n > 1 ? 110 + $i * 980 / ($n - 1) : 600;
    $py = fn ($i) => $i % 2 ? 250 : 90;
    $line = 'M -500 '.$py(0).' L '.$px(0).' '.$py(0);
    for ($i = 1; $i < $n; $i++) {
        $mid = ($px($i - 1) + $px($i)) / 2;
        $line .= " C $mid ".$py($i - 1).", $mid ".$py($i).', '.$px($i).' '.$py($i);
    }
    $line .= ' L 1700 '.$py($n - 1);
@endphp
<section class="route" data-route>
  <div class="route-stage">
    <div class="wrap head center"><h2>{{ $d['flow_title'] ?? '' }}</h2><p class="lead">{{ $d['flow_text'] ?? '' }}</p></div>
    <div class="wrap route-map">
      <svg viewBox="0 0 1200 340" aria-hidden="true"><path class="route-base" d="{{ $line }}"/></svg>
      <div class="route-clip" aria-hidden="true"><div><svg viewBox="0 0 1200 340">
        <defs><linearGradient id="rute" gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="1200" y2="0"><stop stop-color="#1a5355"/><stop offset=".5" stop-color="#429174"/><stop offset="1" stop-color="#9fd02b"/></linearGradient></defs>
        <path class="route-done" d="{{ $line }}"/>
      </svg></div></div>
      <span class="truck" aria-hidden="true">{{ icon('truck', 34) }}</span>
      <ol>
        @foreach ($stages as $st)
          <li style="--x:{{ round($px($loop->index) / 12, 3) }}%;--y:{{ round($py($loop->index) / 3.4, 3) }}%" data-x="{{ round($px($loop->index), 1) }}">
            <span class="stop">@if (!empty($st['image']))<img src="{{ media($st['image']) }}" alt="" loading="lazy">@else{{ icon($st['icon'] ?? null, 60) }}@endif</span>
            <h3>{{ $st['title'] }}</h3>
          </li>
        @endforeach
      </ol>
    </div>
  </div>
</section>
@endif

@if ($certificates->isNotEmpty())
<section class="band">
  <div class="mesh" aria-hidden="true"></div>
  <div class="wrap band-grid">
    <div><h2>{{ $d['cert_title'] ?? '' }}</h2><p>{{ $d['cert_text'] ?? '' }}</p><div class="btns"><a class="btn btn-white" href="/sertifikat-iso">Lihat sertifikasi</a><a class="btn btn-glass" href="/legalitas-pcs">Legalitas</a></div></div>
    <div class="fan">@foreach ($certificates->take(3) as $c)<a href="{{ route('download', $c) }}" target="_blank"><img {!! pic($c->image, '280px') !!} alt="Buka sertifikat" loading="lazy"><span>{{ $c->title }}</span></a>@endforeach</div>
  </div>
</section>
@endif

@if ($clients->isNotEmpty())
<section class="section clients">
  <div class="wrap head"><h2>{{ $d['client_title'] ?? 'Klien' }}</h2><button class="more" type="button" data-pause aria-pressed="false">Jeda</button></div>
  @foreach ($clients->split(2) as $row)
    <div class="belt {{ $loop->even ? 'back' : '' }}" style="--n:{{ $row->count() }}">
      @foreach ([false, true] as $copy)
        <ul @if ($copy) aria-hidden="true" @endif>@foreach ($row as $c)<li><img src="{{ media($c->logo) }}" alt="{{ $copy ? '' : $c->name }}" loading="lazy"></li>@endforeach</ul>
      @endforeach
    </div>
  @endforeach
  @if (!empty($d['group']))
    <div class="wrap">
      <h3 class="group-title">{{ $d['group_title'] ?? '' }}</h3>
      <div class="group">@foreach ($d['group'] as $g)<div>@if (!empty($g['image']))<img src="{{ media($g['image']) }}" alt="" loading="lazy">@endif<p><strong>{{ $g['name'] }}</strong><span>{{ $g['role'] }}</span></p></div>@endforeach</div>
    </div>
  @endif
</section>
@endif

@if ($posts->isNotEmpty())
<section class="section news">
  <div class="wrap">
    <div class="head"><h2>Berita terbaru</h2><a class="more" href="/berita-petrokopindo">Semua artikel</a></div>
    <div class="posts lead-first">@foreach ($posts as $post)@include('partials.post')@endforeach</div>
  </div>
</section>
@endif
@if (!empty($d['social']))
@php $handle = '@'.trim((string) parse_url((string) setting('instagram'), PHP_URL_PATH), '/'); @endphp
<section class="social">
  <div class="wrap">
    <div>
      <h2>{{ ($d['social_title'] ?? '') ?: 'Ikuti kegiatan kami' }}</h2>
      <p>{{ $d['social_text'] ?? '' }}</p>
      @if (setting('instagram'))<a class="btn" href="{{ setting('instagram') }}" target="_blank" rel="noopener">{{ $handle }}</a>@endif
    </div>
    <ul class="grams">
      @foreach (array_slice($d['social'], 0, 4) as $g)
        @if (!empty($g['image']))<li><a href="{{ ($g['url'] ?? '') ?: setting('instagram') }}" target="_blank" rel="noopener" data-peek><img {!! pic($g['image'], '(max-width:700px) 64vw, 220px') !!} alt="{{ $g['alt'] ?? 'Unggahan Instagram PCS' }}" loading="lazy"></a></li>@endif
      @endforeach
    </ul>
  </div>
</section>
@endif
@include('partials.cta', ['cta' => $page->cta])
@endsection
