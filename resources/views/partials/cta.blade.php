@php
    $ctaTitle = ($cta['title'] ?? '') ?: setting('cta_title');
    $ctaText = ($cta['text'] ?? '') ?: setting('cta_text');
    // Foto kecil akan pecah kalau dibentangkan, jadi diganti foto bawaan
    $bg = $cta['image'] ?? null;
    if (! $bg || (@getimagesize(public_path('media/'.$bg))[0] ?? 0) < 1400) {
        // Diambil dari foto pembuka layanan, bergantian per halaman, dan tidak mengulang foto pembuka halaman ini
        $pool = \App\Models\Page::published()->ofType('service')->pluck('hero_image')->filter()->unique()
            ->reject(fn ($f) => $f === (($page ?? null)?->hero_image))->values();
        $bg = $pool->isEmpty() ? setting('header_image') : $pool[crc32(request()->path()) % $pool->count()];
    }
@endphp
<section class="cta">
  @if ($bg)<img {!! pic($bg, '(max-width:900px) 200vw, 100vw') !!} alt="" loading="lazy">@endif
  <div class="wrap cta-text">
    <h2>{{ $ctaTitle }}</h2>
    <p>{{ $ctaText }}</p>
    <div class="btns">
      <a class="btn btn-white" href="{{ ask_url('Minta penawaran '.($service ?? '')) }}">Minta penawaran</a>
      <a class="btn btn-glass" href="{{ ask_url() }}" data-ask>{{ icon('message-circle', 20) }}Tanya asisten</a>
    </div>
  </div>
</section>
