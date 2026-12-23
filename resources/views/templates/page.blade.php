@extends('layout')
@section('title', (string) ($page->meta_title ?: $page->title))
@section('description', (string) ($page->meta_description))
@if ($page->hero_image)@section('image', (string) (media($page->hero_image)))@endif
@unless ($page->is_published)@section('noindex', '1')@endunless
@php
    $isService = $page->type === 'service'; $isSolution = $page->type === 'solution';
    $crumbs = $isService ? [['Layanan', '/layanan-pcs']] : ($isSolution ? [['Solusi industri', '/solusi-industri']] : []);
    $siblings ??= collect();
    if (!$isService && !$isSolution) {
        $parent = \App\Models\MenuItem::with('parent.children')->where('url', $page->url)->whereNotNull('parent_id')->first()?->parent;
        $links = $parent?->children->map(fn ($m) => [$m->label, $m->url]) ?? collect();
    } else {
        $links = $siblings->map(fn ($s) => [$s->title, $s->url]);
    }
    $contacts = setting('whatsapp', []);
@endphp
@section('content')
@include('partials.top', ['title' => $page->title, 'summary' => $page->summary, 'image' => $page->hero_image, 'crumbs' => $crumbs])
<div class="wrap section body-grid">
  <div>
    @yield('extra')
    @include('partials.sections', ['sections' => $page->sections])
  </div>
  <aside class="aside">
    @if ($links->isNotEmpty())
      <nav class="aside-nav" aria-label="Halaman terkait"><h2>{{ $isService ? 'Layanan lain' : ($isSolution ? 'Solusi lain' : ($parent->label ?? 'Terkait')) }}</h2><ul>@foreach ($links as [$label, $url])<li><a href="{{ $url }}" @if ($url === $page->url) aria-current="page" @endif>{{ $label }}</a></li>@endforeach</ul></nav>
    @endif
    <div class="contact-box">
      <h2>Bicara dengan tim PCS</h2>
      <p>Telepon {{ setting('phone') }} atau kirim pesan WhatsApp.</p>
      @foreach (array_slice($contacts, 0, 2) as $c)<a class="btn {{ $loop->first ? '' : 'btn-line' }} btn-sm" href="{{ wa_link($c['number'], 'Halo '.$c['name'].', saya ingin bertanya tentang '.$page->title.'.') }}" target="_blank" rel="noopener">{{ icon('message-circle', 19) }}{{ $c['name'] }}</a>@endforeach
    </div>
  </aside>
</div>
@if (!empty($products) && $products->isNotEmpty())
<section class="section mist"><div class="wrap"><div class="head"><h2>Unit yang tersedia</h2><a class="more" href="/katalog-sewa-alat-berat">Buka katalog</a></div><div class="units" style="background:none;margin-top:0">@foreach ($products as $unit)@include('partials.unit')@endforeach</div></div></section>
@endif
@include('partials.cta', ['cta' => $page->cta, 'service' => $isService ? $page->title : null])
@endsection
