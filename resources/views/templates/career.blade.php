@extends('templates.page')
@section('extra')
<section id="lowongan" style="margin-bottom:72px">
  <h2 style="margin-bottom:18px">Lowongan yang dibuka</h2>
  @forelse ($vacancies as $v)
    @if ($loop->first)<div class="rows">@endif
    <a class="row" style="grid-template-columns:1fr auto" href="{{ $v->url }}"><div><h3>{{ $v->title }}</h3><p>{{ collect([$v->department, $v->location, $v->type])->filter()->join(', ') }}</p></div>@if ($v->deadline)<span class="meta">Batas {{ $v->deadline->translatedFormat('j F Y') }}</span>@endif</a>
    @if ($loop->last)</div>@endif
  @empty
    <div class="contact-box"><p style="margin:0">Saat ini PCS belum membuka penerimaan tenaga kerja. Lowongan baru akan diumumkan di halaman ini dan kanal resmi PCS.</p></div>
  @endforelse
</section>
@endsection
