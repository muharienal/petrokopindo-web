@php
    $path = '/'.trim(request()->path(), '/');
    $isActive = fn ($item) => $path === $item->url || ($item->url !== '/' && str_starts_with($path, $item->url.'/')) || $item->children->contains('url', $path);
@endphp
<header class="site-head">
  <div class="wrap bar">
    <a class="logo" href="/"><img src="{{ media(setting('logo_light')) }}" alt="{{ setting('site_name') }}, ke beranda" width="196" height="47"></a>
    <nav class="nav" id="nav" aria-label="Menu utama">
      <ul>
        @foreach ($menu as $item)
          <li>
            <div class="nav-row">
              <a href="{{ $item->url }}" @if ($isActive($item)) aria-current="true" @endif>{{ $item->label }}</a>
              @if ($item->children->isNotEmpty())
                <button type="button" aria-expanded="false" aria-label="Buka menu {{ $item->label }}">{{ icon('chevron-down', 16) }}</button>
              @endif
            </div>
            @if ($item->children->isNotEmpty())
              @php $preview = $item->children->map(fn ($c) => $menuImages[$c->url] ?? null)->filter()->first(); @endphp
              <ul class="sub {{ $preview ? 'has-preview' : '' }}">
                @if ($preview)<li class="preview" aria-hidden="true"><img src="{{ media($preview) }}" alt="" loading="lazy"></li>@endif
                @foreach ($item->children as $child)
                  <li><a href="{{ $child->url }}" @if ($img = $menuImages[$child->url] ?? null) data-preview="{{ media($img) }}" @endif>{{ $child->label }}@if ($child->description)<small>{{ $child->description }}</small>@endif</a></li>
                @endforeach
              </ul>
            @endif
          </li>
        @endforeach
      </ul>
      <div class="nav-cta"><a class="btn btn-white" href="/minta-penawaran">Minta penawaran</a></div>
    </nav>
    <div class="tools">
      <button class="tool notranslate" type="button" id="lang" aria-label="Read in English">EN</button>
      <a class="tool" href="/cari" aria-label="Cari">{{ icon('search', 21) }}</a>
      <a class="btn btn-white btn-sm" href="/minta-penawaran">Minta penawaran</a>
      <button class="tool burger" type="button" aria-expanded="false" aria-controls="nav" aria-label="Menu">{{ icon('menu', 26) }}</button>
    </div>
  </div>
</header>
