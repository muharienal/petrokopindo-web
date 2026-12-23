@php
    $path = page_path();
    $isActive = fn ($item) => $path === $item->url || ($item->url !== '/' && str_starts_with($path, $item->url.'/')) || $item->children->contains('url', $path);
@endphp
<header class="site-head">
  <div class="wrap bar">
    <a class="logo" href="/"><img src="{{ media(setting('logo')) }}" alt="{{ setting('site_name') }}, ke beranda" width="196" height="47"></a>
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
                @if ($preview)<li class="preview" aria-hidden="true"><img src="{{ thumb($preview, 960) }}" alt="" loading="lazy" decoding="async"></li>@endif
                @foreach ($item->children as $child)
                  <li><a href="{{ $child->url }}" @if ($img = $menuImages[$child->url] ?? null) data-preview="{{ thumb($img, 960) }}" @endif>{{ $child->label }}@if ($child->description)<small>{{ $child->description }}</small>@endif</a></li>
                @endforeach
              </ul>
            @endif
          </li>
        @endforeach
      </ul>
      <div class="nav-cta"><a class="btn btn-white" href="{{ ask_url() }}" data-ask>HaloPCS</a></div>
    </nav>
    <div class="tools">
      @php $langs = \App\Support\Tr::LOCALES; $lang = \App\Support\Tr::lang(); $here = $path.(request()->getQueryString() ? '?'.request()->getQueryString() : ''); @endphp
      <div class="lang">
        <button class="tool" type="button" aria-expanded="false" aria-label="Pilih bahasa">{{ icon('globe', 19) }}<!--asli-->{{ $langs[$lang][0] }}<!--/asli-->{{ icon('chevron-down', 13) }}</button>
        <ul><!--asli-->@foreach ($langs as $code => [$short, $name, , $tag])<li><a href="{{ url(($code === 'id' ? '' : $code).$here) }}" lang="{{ $tag }}" hreflang="{{ $tag }}" @if ($code === $lang) aria-current="true" @endif>{{ $name }}</a></li>@endforeach<!--/asli--></ul>
      </div>
      <a class="btn btn-white btn-sm" href="{{ ask_url() }}" data-ask>{{ icon('message-circle', 19) }}HaloPCS</a>
      <button class="tool burger" type="button" aria-expanded="false" aria-controls="nav" aria-label="Menu">{{ icon('menu', 26) }}</button>
    </div>
  </div>
</header>
