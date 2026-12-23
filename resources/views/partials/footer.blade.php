@php
    $footServices = \App\Models\Page::published()->ofType('service')->get(['title', 'path']);
@endphp
<footer class="foot">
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
      <p><a href="{{ ask_url() }}" data-ask>Tanya PCS</a></p>
      <p>
        @foreach (['instagram' => 'Instagram', 'youtube' => 'YouTube', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn'] as $key => $label)
          @if (setting($key))<a href="{{ setting($key) }}" target="_blank" rel="noopener">{{ $label }}</a>&ensp;@endif
        @endforeach
      </p>
    </address>
  </div>
  <div class="wrap foot-end"><span>© {{ date('Y') }} {{ setting('site_name') }}</span><span>{{ setting('tagline') }}</span></div>
</footer>
@include('partials.chat')
<dialog class="lightbox" aria-label="Foto"><button class="btn btn-glass btn-sm" type="button">Tutup</button><img src="data:," alt=""><p></p></dialog>
