@php
    $footServices = \App\Models\Page::published()->ofType('service')->get(['title', 'path']);
    $wa = setting('whatsapp', []);
    $waText = 'Halo PCS, saya melihat halaman '.url()->current().' dan ingin bertanya tentang ';
@endphp
<footer class="foot">
  @if (setting('footer_image'))<img {!! pic(setting('footer_image'), '50vw') !!} alt="" loading="lazy">@endif
  <div class="wrap foot-grid">
    <div>
      <img class="foot-logo" src="{{ media(setting('logo_light')) }}" alt="{{ setting('site_name') }}" width="220" height="53" loading="lazy">
      <p>{{ setting('footer_text') }}</p>
    </div>
    <div>
      <h2>Layanan</h2>
      <ul>
        @foreach ($footServices as $s)<li><a href="{{ $s->url }}">{{ $s->title }}</a></li>@endforeach
        <li><a href="/katalog-sewa-alat-berat">Katalog alat berat</a></li>
      </ul>
    </div>
    <div>
      <h2>Perusahaan</h2>
      <ul>
        <li><a href="/profil-pcs">Profil</a></li>
        <li><a href="/sertifikat-iso">Sertifikat ISO</a></li>
        <li><a href="/legalitas-pcs">Legalitas</a></li>
        <li><a href="/pusat-dokumen-digital">Pusat dokumen</a></li>
        <li><a href="/pelaporan-pelanggaran">Pelaporan pelanggaran</a></li>
        <li><a href="/karir">Karier</a></li>
      </ul>
    </div>
    <address>
      <h2>Kontak</h2>
      <p>{!! nl2br(e(setting('address'))) !!}</p>
      <p><a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{{ setting('phone') }}</a><br><a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></p>
      <p>
        @foreach (['instagram' => 'Instagram', 'youtube' => 'YouTube', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn'] as $key => $label)
          @if (setting($key))<a href="{{ setting($key) }}" target="_blank" rel="noopener">{{ $label }}</a>&ensp;@endif
        @endforeach
      </p>
    </address>
  </div>
  <div class="wrap foot-end"><span>© {{ date('Y') }} {{ setting('site_name') }}</span><span>{{ setting('tagline') }}</span></div>
</footer>
@if ($wa)
<div class="wa">
  <button type="button" aria-expanded="false" aria-label="Hubungi lewat WhatsApp">{{ icon('message-circle', 24) }}<span><b>WhatsApp</b></span></button>
  <div class="wa-list" hidden>
    <p>Pilih kontak PCS</p>
    @foreach ($wa as $c)<a href="{{ wa_link($c['number'], $waText) }}" target="_blank" rel="noopener">{{ $c['name'] }}<small>{{ $c['role'] ?? '' }}</small></a>@endforeach
  </div>
</div>
@endif
<dialog class="lightbox" aria-label="Foto"><form method="dialog"><button class="btn btn-glass btn-sm">Tutup</button></form><img src="data:," alt=""><p></p></dialog>
