@php
    $ctaTitle = ($cta['title'] ?? '') ?: setting('cta_title');
    $ctaText = ($cta['text'] ?? '') ?: setting('cta_text');
    $first = setting('whatsapp', [])[0] ?? null;
@endphp
<section class="cta">
  <div class="wrap">
    <div><h2>{{ $ctaTitle }}</h2><p>{{ $ctaText }}</p></div>
    <div class="btns">
      <a class="btn btn-leaf" href="/minta-penawaran{{ !empty($service) ? '?layanan='.rawurlencode($service) : '' }}">Minta penawaran</a>
      @if ($first)<a class="btn btn-ghost" href="{{ wa_link($first['number'], 'Halo PCS, saya ingin bertanya tentang '.($service ?? 'layanan PCS').'.') }}" target="_blank" rel="noopener">{{ icon('message-circle', 20) }}WhatsApp {{ $first['name'] }}</a>@endif
    </div>
  </div>
</section>
