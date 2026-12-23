@extends('layout')
@section('title', (string) ($page->meta_title ?: $page->title))
@section('description', (string) ($page->meta_description))
@section('content')
@include('partials.top', ['title' => $page->title, 'summary' => $page->summary, 'image' => $page->hero_image])
<div class="air"><div class="wrap section two-col">
  <div id="formulir" class="form-card">
    <h2 style="font-size:1.7rem;margin-bottom:22px">Kirim pesan</h2>
    @if (session('sent'))<div class="ok" role="status">{{ session('sent') }}</div>@else
    @include('partials.errors')
    <form class="form" method="post" action="{{ route('contact') }}" data-once>@csrf @include('partials.trap')
      <div class="two">@include('partials.input', ['name' => 'name', 'label' => 'Nama', 'required' => true, 'auto' => 'name'])@include('partials.input', ['name' => 'company', 'label' => 'Perusahaan', 'auto' => 'organization'])</div>
      <div class="two">@include('partials.input', ['name' => 'phone', 'label' => 'Telepon atau WhatsApp', 'type' => 'tel', 'required' => true, 'auto' => 'tel'])@include('partials.input', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'auto' => 'email'])</div>
      @include('partials.input', ['name' => 'message', 'label' => 'Pesan', 'type' => 'textarea', 'required' => true])
      <div class="btns"><button class="btn" type="submit">Kirim pesan</button><a class="btn btn-line" href="/minta-penawaran">Minta penawaran</a></div>
    </form>@endif
  </div>
  <div class="contact-list">
    <div>{{ icon('map-pin', 26) }}<p><strong>Kantor pusat</strong>{!! nl2br(e(setting('address'))) !!}@if (setting('map_link'))<br><a href="{{ setting('map_link') }}" target="_blank" rel="noopener">Buka di Google Maps</a>@endif</p></div>
    <div>{{ icon('phone', 26) }}<p><strong>Telepon</strong><a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{{ setting('phone') }}</a>@if (setting('fax'))<br>Faksimili {{ setting('fax') }}@endif</p></div>
    <div>{{ icon('message-circle', 26) }}<p><strong>WhatsApp</strong>@foreach (setting('whatsapp', []) as $c)<a href="{{ wa_link($c['number']) }}" target="_blank" rel="noopener">{{ $c['name'] }}, {{ $c['number'] }}</a><br>@endforeach</p></div>
    <div>{{ icon('mail', 26) }}<p><strong>Email</strong><a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></p></div>
    @if (setting('hours'))<div>{{ icon('clock', 26) }}<p><strong>Jam operasional</strong>@foreach (setting('hours') as $h){{ $h['day'] }}, {{ $h['time'] }}<br>@endforeach</p></div>@endif
  </div>
</div></div>
@if (setting('map_embed'))<iframe class="map" style="margin-top:12px" src="{{ setting('map_embed') }}" title="Peta lokasi PCS Building" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>@endif
<div class="wrap section">@include('partials.sections', ['sections' => $page->sections])</div>
@endsection
