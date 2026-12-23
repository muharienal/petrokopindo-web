@php
    $siteName = setting('site_name');
    $metaTitle = trim($__env->yieldContent('title'));
    $metaDesc = trim($__env->yieldContent('description')) ?: setting('footer_text');
    $ogImage = trim($__env->yieldContent('image')) ?: media(setting('og_image'));
@endphp
<!doctype html>
<html lang="{{ \App\Support\Tr::LOCALES[\App\Support\Tr::lang()][3] }}" class="no-js">
<head>
<meta charset="utf-8">
<script>document.documentElement.className = matchMedia("(prefers-reduced-motion:reduce)").matches ? "js" : "js motion";["pageswap","pagereveal"].forEach(n=>addEventListener(n,e=>{const t=e.viewTransition;t&&[t.ready,t.finished,t.updateCallbackDone].forEach(p=>p.catch(()=>{}))}))</script>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{!! $metaTitle ? $metaTitle.' | '.e('PCS Petrokopindo') : e($siteName) !!}</title>
<meta name="description" content="{!! $metaDesc !!}">
@hasSection('indonesia')
<link rel="canonical" href="{{ url(page_path()) }}">
@else
<link rel="canonical" href="{{ url()->current() }}">
@foreach (\App\Support\Tr::LOCALES as $code => $l)<link rel="alternate" hreflang="{{ $l[3] }}" href="{{ url(rtrim(($code === 'id' ? '' : $code).page_path(), '/')) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ url(page_path()) }}">
@endif
@hasSection('noindex')<meta name="robots" content="noindex">@endif
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="{{ ['id' => 'id_ID', 'en' => 'en_US', 'zh' => 'zh_CN'][\App\Support\Tr::lang()] }}">
<meta property="og:type" content="@yield('og_type', 'website')">
<meta property="og:title" content="{!! $metaTitle ?: e($siteName) !!}">
<meta property="og:description" content="{!! $metaDesc !!}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ url($ogImage) }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#062b2a">
@if (setting('google_verification'))<meta name="google-site-verification" content="{{ setting('google_verification') }}">@endif
<link rel="icon" href="/favicon.ico" sizes="32x32">
<link rel="icon" href="/favicon.png" type="image/png">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="preload" href="/assets/fonts/poppins-600.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/manrope.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ asset_v('assets/css/site.css') }}">
<script type="speculationrules">{"prefetch":[{"where":{"and":[{"href_matches":"/*"},{"not":{"href_matches":["/admin*","/unduh/*","/en/unduh/*","/zh/unduh/*","/documents/*","/media/*"]}},{"not":{"selector_matches":"[target=_blank],[data-ask],[href*='tanya=']"}}]},"eagerness":"moderate"}]}</script>
@stack('head')
@if (setting('ga_id') && app()->isProduction())
<script async src="https://www.googletagmanager.com/gtag/js?id={{ setting('ga_id') }}"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config',@json(setting('ga_id')));</script>
@endif
</head>
<body @if (($page->template ?? null) === 'home')class="home"@endif>
<a class="skip" href="#isi">Langsung ke isi</a>
@if (setting('announcement_on') && setting('announcement_text'))
<div class="notice">@if (setting('announcement_url'))<a href="{{ setting('announcement_url') }}">{{ setting('announcement_text') }}</a>@else{{ setting('announcement_text') }}@endif</div>
@endif
@include('partials.header')
<main id="isi">
@yield('content')
</main>
@include('partials.footer')
@if (\App\Support\Tr::lang() !== 'id')<script type="application/json" id="teks">{!! json_encode(collect(config('site.script_texts'))->mapWithKeys(fn ($t) => [$t => \App\Support\Tr::text($t)]), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>@endif
<script>window.T=(d=>s=>d[s]||s)(JSON.parse(document.getElementById('teks')?.textContent||'{}'))</script>
<script src="{{ asset_v('assets/js/site.js') }}" defer></script>
<script src="{{ asset_v('assets/js/assistant.js') }}" defer></script>
</body>
</html>
