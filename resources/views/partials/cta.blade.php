@php
    $ctaTitle = ($cta['title'] ?? '') ?: setting('cta_title');
    $ctaText = ($cta['text'] ?? '') ?: setting('cta_text');
    $first = setting('whatsapp', [])[0] ?? null;
@endphp
<section class="cta {{ empty($cta['image']) ? '' : 'with-photo' }}">
  <div class="mesh dark" aria-hidden="true"><i></i><i></i></div>
  <div class="wrap">
    <div class="cta-text">
      <h2>{{ $ctaTitle }}</h2>
      <p>{{ $ctaText }}</p>
      <div class="btns">
        <a class="btn btn-white" href="/minta-penawaran{{ !empty($service) ? '?layanan='.rawurlencode($service) : '' }}">Minta penawaran</a>
        @if ($first)<a class="btn btn-glass" href="{{ wa_link($first['number'], 'Halo PCS, saya ingin bertanya tentang '.($service ?? 'layanan PCS').'.') }}" target="_blank" rel="noopener">{{ icon('message-circle', 20) }}WhatsApp {{ $first['name'] }}</a>@endif
      </div>
    </div>
    @if (!empty($cta['image']))<div class="cta-photo"><img {!! pic($cta['image'], '(max-width:860px) 92vw, 580px') !!} alt="" loading="lazy"></div>@endif
  </div>
</section>
