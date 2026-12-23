@extends('layout')
@section('title', (string) ($page->meta_title))
@section('description', (string) ($page->meta_description))
@php $d = $page->data ?? []; $stages = $d['stages'] ?? []; @endphp
@push('head')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => setting('site_name'), 'alternateName' => 'PCS', 'url' => url('/'), 'logo' => url(media(setting('logo'))), 'foundingDate' => '1990-04-18', 'telephone' => setting('phone'), 'email' => setting('email'), 'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Jl. Raya Roomo No. 242', 'addressLocality' => 'Gresik', 'addressRegion' => 'Jawa Timur', 'postalCode' => '61151', 'addressCountry' => 'ID'], 'sameAs' => array_values(array_filter([setting('instagram'), setting('youtube'), setting('facebook'), setting('linkedin')]))], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
@section('content')
<section class="hero">
  <div class="hero-panel">
    <h1>{{ $d['hero_title'] ?? $page->title }}</h1>
    <p>{{ $d['hero_text'] ?? '' }}</p>
    <div class="btns">
      @if (!empty($d['cta1_label']))<a class="btn btn-leaf" href="{{ $d['cta1_url'] ?: '/minta-penawaran' }}">{{ $d['cta1_label'] }}</a>@endif
      @if (!empty($d['cta2_label']))<a class="btn btn-ghost" href="{{ $d['cta2_url'] ?: '/layanan-pcs' }}">{{ $d['cta2_label'] }}</a>@endif
    </div>
  </div>
  <div class="hero-photos">
    @foreach ($stages as $i => $st)@if (!empty($st['image']))<img @if ($loop->first) class="on" src="{{ media($st['image']) }}" fetchpriority="high" @else src="data:," data-src="{{ media($st['image']) }}" @endif alt="">@endif @endforeach
  </div>
</section>
@if ($stages)
<section class="belt" aria-label="Alur layanan terintegrasi">
  <div class="belt-tabs" role="tablist">
    @foreach ($stages as $i => $st)<button class="belt-tab" role="tab" id="tahap-{{ $i }}" aria-controls="isi-{{ $i }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? 0 : -1 }}">{{ $st['title'] }}</button>@endforeach
  </div>
  <div class="wrap">@foreach ($stages as $i => $st)<p class="belt-panel belt-text" role="tabpanel" id="isi-{{ $i }}" aria-labelledby="tahap-{{ $i }}" @unless ($loop->first) hidden @endunless>{{ $st['text'] }}</p>@endforeach</div>
</section>
@endif

<section class="section">
  <div class="wrap split">
    <div>
      <h2>{{ $d['intro_title'] ?? '' }}</h2>
      <p class="lead">{{ $d['intro_text'] ?? '' }}</p>
      <a class="btn btn-line" href="/profil-pcs">Profil perusahaan</a>
      @if (!empty($d['stats']))<dl class="figures">@foreach ($d['stats'] as $st)<div><dt>{{ $st['label'] }}</dt><dd>{{ $st['value'] }}</dd></div>@endforeach</dl>@endif
    </div>
    @if (!empty($d['intro_image']))<div class="cut"><img src="{{ media($d['intro_image']) }}" alt="Insan PCS dalam kegiatan K3" loading="lazy"></div>@endif
  </div>
</section>

<section class="section mist">
  <div class="wrap">
    <div class="head"><h2>Enam layanan yang saling menyambung</h2><a class="more" href="/layanan-pcs">Semua layanan</a></div>
    <div class="tiles">
      @foreach ($services as $s)<a class="tile" href="{{ $s->url }}"><img src="{{ media($s->hero_image ?: $s->card_image) }}" alt="" loading="lazy"><h3>{{ $s->title }}</h3><p>{{ $s->summary }}</p></a>@endforeach
    </div>
  </div>
</section>

@if ($certificates->isNotEmpty())
<section class="section proof">
  <div class="wrap split">
    <div><h2>{{ $d['cert_title'] ?? '' }}</h2><p>{{ $d['cert_text'] ?? '' }}</p><div class="btns"><a class="btn btn-leaf" href="/sertifikat-iso">Lihat sertifikat</a><a class="btn btn-ghost" href="/legalitas-pcs">Legalitas</a></div></div>
    <div class="certs">@foreach ($certificates->take(3) as $c)<a href="{{ route('download', $c) }}" target="_blank"><img src="{{ media($c->image) }}" alt="Sertifikat {{ $c->title }}" loading="lazy">{{ $c->title }}<span>{{ $c->description }}</span></a>@endforeach</div>
  </div>
</section>
@endif

<section class="section">
  <div class="wrap">
    @if ($clients->isNotEmpty())
      <div class="head"><h2>{{ $d['client_title'] ?? 'Klien' }}</h2></div>
      <ul class="logos">@foreach ($clients as $c)<li>@if ($c->url)<a href="{{ $c->url }}" target="_blank" rel="noopener">@endif<img src="{{ media($c->logo) }}" alt="{{ $c->name }}" loading="lazy">@if ($c->url)</a>@endif</li>@endforeach</ul>
    @endif
    @if (!empty($d['group']))
      <h3 style="margin:56px 0 18px;font-size:1.4rem">{{ $d['group_title'] ?? '' }}</h3>
      <div class="group">@foreach ($d['group'] as $g)<div>@if (!empty($g['image']))<img src="{{ media($g['image']) }}" alt="" loading="lazy">@endif<p><strong>{{ $g['name'] }}</strong><span>{{ $g['role'] }}</span></p></div>@endforeach</div>
    @endif
  </div>
</section>

@if ($posts->isNotEmpty())
<section class="section mist">
  <div class="wrap">
    <div class="head"><h2>Berita dan wawasan</h2><a class="more" href="/berita-petrokopindo">Semua artikel</a></div>
    <div class="news">
      @include('partials.post', ['post' => $posts->first()])
      <div class="news-side">@foreach ($posts->skip(1) as $post)@include('partials.post')@endforeach</div>
    </div>
  </div>
</section>
@endif
@include('partials.cta', ['cta' => $page->cta])
@endsection
