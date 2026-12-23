@extends('layout')
@section('title', (string) ($page->meta_title ?: $page->title))
@section('description', (string) ($page->meta_description))
@section('content')
@include('partials.top', ['title' => $page->title, 'summary' => $page->summary, 'image' => $page->hero_image])
<div class="air"><div class="wrap section two-col">
  <div data-chat-home>
    <noscript><p class="callout">Asisten PCS memerlukan JavaScript. Aktifkan JavaScript di browser Anda, atau telepon {{ setting('phone') }}.</p></noscript>
  </div>
  <div class="contact-list">
    <div>{{ icon('map-pin', 26) }}<p><strong>Kantor pusat</strong>{!! nl2br(e(setting('address'))) !!}@if (setting('map_link'))<br><a href="{{ setting('map_link') }}" target="_blank" rel="noopener">Buka di Google Maps</a>@endif</p></div>
    @if (setting('hours'))<div>{{ icon('clock', 26) }}<p><strong>Jam operasional</strong>@foreach (setting('hours') as $h){{ $h['day'] }}, {{ $h['time'] }}<br>@endforeach</p></div>@endif
    <div>{{ icon('headset', 26) }}<p><strong>Perlu bicara dengan tim kami?</strong>Tulis kebutuhan Anda. Asisten memberikan kontak yang sesuai bidangnya.<br><a href="{{ ask_url('Bicara dengan tim PCS') }}">Minta kontak</a></p></div>
  </div>
</div></div>
@if (setting('map_embed'))<iframe class="map" src="{{ setting('map_embed') }}" title="Peta lokasi PCS Building" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>@endif
<div class="wrap section">@include('partials.sections', ['sections' => $page->sections])</div>
@endsection
