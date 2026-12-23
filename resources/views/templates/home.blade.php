@extends('layout')
@section('title', (string) ($page->meta_title))
@section('description', (string) ($page->meta_description))
@php $d = $page->data ?? []; $stages = $d['stages'] ?? []; @endphp
@push('head')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => setting('site_name'), 'alternateName' => 'PCS', 'url' => url('/'), 'logo' => url(media(setting('logo'))), 'foundingDate' => '1990-04-18', 'telephone' => setting('phone'), 'email' => setting('email'), 'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Jl. Raya Roomo No. 242', 'addressLocality' => 'Gresik', 'addressRegion' => 'Jawa Timur', 'postalCode' => '61151', 'addressCountry' => 'ID'], 'sameAs' => array_values(array_filter([setting('instagram'), setting('youtube'), setting('facebook'), setting('linkedin')]))], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
@section('content')
<section class="hero">
  <canvas class="mesh" data-mesh="light" aria-hidden="true"></canvas>
  <div class="wrap hero-text">
    <h1 data-lines>{{ $d['hero_title'] ?? $page->title }}</h1>
    <div class="hero-row">
      <p>{{ $d['hero_text'] ?? '' }}</p>
      <div class="btns">
        @if (!empty($d['cta1_label']))<a class="btn" href="{{ $d['cta1_url'] ?: '/layanan-pcs' }}">{{ $d['cta1_label'] }}</a>@endif
        @if (!empty($d['cta2_label']))<a class="btn btn-line" href="{{ $d['cta2_url'] ?: '/hubungi-pcs' }}">{{ $d['cta2_label'] }}</a>@endif
      </div>
    </div>
  </div>
  @if (!empty($d['hero_image']))<div class="hero-photo" data-expand><img src="{{ media($d['hero_image']) }}" alt="Gedung PCS di Roomo, Gresik, dilihat dari udara" fetchpriority="high"></div>@endif
</section>

<section class="section">
  <div class="wrap about">
    <div>
      <h2>{{ $d['intro_title'] ?? '' }}</h2>
      <p class="statement" data-fill>{{ $d['intro_text'] ?? '' }}</p>
      <a class="btn btn-line" href="/profil-pcs">Profil Petrokopindo</a>
    </div>
    @if (!empty($d['intro_image']))<div class="about-photo"><img src="{{ media($d['intro_image']) }}" alt="Insan PCS, gedung PCS, dan armada alat berat" loading="lazy"></div>@endif
  </div>
  @if (!empty($d['stats']))<dl class="wrap figures">@foreach ($d['stats'] as $st)<div><dt>{{ $st['label'] }}</dt><dd data-count>{{ $st['value'] }}</dd></div>@endforeach</dl>@endif
</section>

<section class="section-services">
  <div class="wrap head"><h2>Bisnis kami</h2><a class="more" href="/layanan-pcs">Semua layanan</a></div>
  <div class="wrap panels">
    @foreach ($services as $item)
      <a class="panel {{ $loop->first ? 'on' : '' }}" href="{{ $item->url }}">
        @if ($item->image)<img src="{{ media($item->image) }}" alt="" loading="lazy">@endif
        <span class="panel-side" aria-hidden="true">{{ $item->title }}</span>
        <span class="panel-text"><strong>{{ $item->title }}</strong><span>{{ $item->summary }}</span></span>
        <span class="panel-go" aria-hidden="true">{{ icon('arrow-up-right', 22) }}</span>
      </a>
    @endforeach
  </div>
</section>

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
      <svg viewBox="0 0 1200 340" aria-hidden="true">
        <defs><linearGradient id="rute" gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="1200" y2="0"><stop stop-color="#077039"/><stop offset=".6" stop-color="#5ebb47"/><stop offset="1" stop-color="#ce9a2f"/></linearGradient></defs>
        <path class="route-base" d="{{ $line }}"/><path class="route-done" d="{{ $line }}"/>
      </svg>
      <span class="truck" aria-hidden="true">{{ icon('truck', 30) }}</span>
      <ol>
        @foreach ($stages as $st)
          <li style="--x:{{ round($px($loop->index) / 12, 3) }}%;--y:{{ round($py($loop->index) / 3.4, 3) }}%" data-x="{{ round($px($loop->index), 1) }}">
            @if (!empty($st['image']))<span><img src="{{ media($st['image']) }}" alt="" loading="lazy"></span>@endif
            <h3>{{ $st['title'] }}</h3>
          </li>
        @endforeach
      </ol>
    </div>
  </div>
</section>
@endif

@if ($forklifts->isNotEmpty())
<section class="section picker" data-picker>
  <div class="wrap picker-grid">
    <div>
      <h2><label for="beban">{{ ($d['picker_title'] ?? '') ?: 'Berapa berat muatan Anda?' }}</label></h2>
      <output class="load" for="beban"><b data-load>4,0</b> ton</output>
      <input type="range" id="beban" min="0.5" max="{{ $forklifts->last()['load'] }}" step="0.1" value="4" aria-describedby="beban-teks">
      <div class="ticks" aria-hidden="true"><span>0,5 ton</span><span>{{ str_replace('.', ',', $forklifts->last()['load']) }} ton</span></div>
      <p id="beban-teks">{{ $d['picker_text'] ?? '' }}</p>
    </div>
    <div class="picker-view">
      @foreach ($forklifts as $f)
        <article class="pick" data-max="{{ $f['load'] }}" @if (! $loop->first) hidden @endif>
          <span class="pick-size" aria-hidden="true">{{ $f['page']->data['capacity'] ?? '' }}</span>
          <img src="{{ media($f['page']->image) }}" alt="{{ $f['page']->title }}" loading="lazy">
          <div class="pick-info">
            <h3>{{ preg_replace('/^Sewa /', '', $f['page']->title) }}</h3>
            <div class="btns"><a class="btn btn-sm" href="/minta-penawaran?layanan={{ rawurlencode($f['page']->title) }}">Minta penawaran</a><a class="btn btn-line btn-sm" href="{{ $f['page']->url }}">Lihat detail</a></div>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>
@endif

@if ($certificates->isNotEmpty())
<section class="band">
  <canvas class="mesh" data-mesh="dark" aria-hidden="true"></canvas>
  <div class="wrap band-grid">
    <div><h2>{{ $d['cert_title'] ?? '' }}</h2><p>{{ $d['cert_text'] ?? '' }}</p><div class="btns"><a class="btn btn-white" href="/sertifikat-iso">Lihat sertifikasi</a><a class="btn btn-glass" href="/legalitas-pcs">Legalitas</a></div></div>
    <div class="fan">@foreach ($certificates->take(3) as $c)<a href="{{ route('download', $c) }}" target="_blank"><img src="{{ media($c->image) }}" alt="Buka sertifikat" loading="lazy"><span>{{ $c->title }}</span></a>@endforeach</div>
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
@include('partials.cta', ['cta' => $page->cta])
@endsection
