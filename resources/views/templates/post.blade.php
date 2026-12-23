@extends('layout')
@section('title', (string) ($post->meta_title ?: $post->title))
@section('description', (string) ($post->meta_description ?: $post->excerpt))
@section('og_type', 'article')
@section('indonesia', '1')
@if ($post->image)@section('image', (string) (media($post->image)))@endif
@unless ($post->isLive())@section('noindex', '1')@endunless
@push('head')
<script type="application/ld+json">{!! json_encode(['@@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $post->title, 'image' => $post->image ? url(media($post->image)) : null, 'datePublished' => $post->published_at?->toIso8601String(), 'dateModified' => $post->updated_at?->toIso8601String(), 'author' => ['@type' => 'Organization', 'name' => setting('site_name')], 'publisher' => ['@type' => 'Organization', 'name' => setting('site_name'), 'logo' => ['@type' => 'ImageObject', 'url' => url(media(setting('logo')))]]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
@php $wide = $post->image && (@getimagesize(public_path('media/'.$post->image))[0] ?? 0) >= 1400; @endphp
@section('content')
@include('partials.top', ['title' => $post->title, 'summary' => null, 'image' => $wide ? $post->image : null, 'plain' => true, 'crumbs' => [['Berita', '/berita-petrokopindo']], 'slot' => '<div class="meta" style="margin-top:20px"><time>'.e(tanggal($post->published_at)).'</time><span>'.e($post->categories->pluck('name')->join(', ')).'</span><span>'.$post->reading_minutes.' menit baca</span></div>'])
<div class="wrap section" style="padding-top:clamp(44px,5vw,72px)">
  @if ($post->image && ! $wide)<img class="article-img" {!! pic($post->image, '(max-width:1320px) 92vw, 1320px') !!} alt="" style="margin-bottom:36px;view-transition-name:utama">@endif
  <article class="article">
    @if (\App\Support\Tr::lang() !== 'id')<p class="callout only-id">Artikel ini tersedia dalam bahasa Indonesia.</p>@endif
    <div class="prose" lang="id"><!--asli-->{!! $post->body !!}<!--/asli--></div>
    <div class="share">
      <a class="btn btn-line btn-sm" href="https://wa.me/?text={{ rawurlencode($post->title.' '.url($post->url)) }}" target="_blank" rel="noopener">Bagikan ke WhatsApp</a>
      <a class="btn btn-line btn-sm" href="https://www.linkedin.com/sharing/share-offsite/?url={{ rawurlencode(url($post->url)) }}" target="_blank" rel="noopener">LinkedIn</a>
      <button class="btn btn-line btn-sm" type="button" data-copy="{{ url($post->url) }}">{{ icon('link', 18) }}<span>Salin tautan</span></button>
    </div>
  </article>
</div>
@if ($related->isNotEmpty())<section class="section air"><div class="wrap"><div class="head"><h2>Artikel terkait</h2></div><div class="posts">@foreach ($related as $post)@include('partials.post')@endforeach</div></div></section>@endif
@include('partials.cta', ['cta' => null])
@endsection
