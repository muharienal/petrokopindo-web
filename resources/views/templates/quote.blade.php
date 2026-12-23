@extends('layout')
@section('title', 'Minta Penawaran')
@section('description', 'Minta penawaran sewa alat berat, angkutan truk, pergudangan, MBU, dan layanan logistik industri dari PCS Gresik.')
@section('content')
@include('partials.top', ['title' => 'Minta penawaran', 'summary' => 'Makin lengkap informasinya, makin cepat dan akurat penawaran dari kami.', 'image' => null, 'plain' => true])
<div class="air"><div class="wrap section two-col">
  <div id="formulir" class="form-card">
    @if (session('sent'))<div class="ok" role="status">{{ session('sent') }}</div><a href="/">Kembali ke beranda</a>@else
    @include('partials.errors')
    <form class="form" method="post" action="/minta-penawaran" data-once>@csrf @include('partials.trap')
      @include('partials.input', ['name' => 'service', 'label' => 'Layanan atau unit', 'type' => 'select', 'required' => true, 'options' => ['Layanan' => $services, 'Alat berat' => $products], 'value' => $selected])
      <div class="two">@include('partials.input', ['name' => 'location', 'label' => 'Lokasi pekerjaan', 'required' => true, 'hint' => 'Untuk angkutan, tulis titik muat dan tujuan'])@include('partials.input', ['name' => 'schedule', 'label' => 'Jadwal atau durasi', 'hint' => 'Contoh: 10 hari mulai 5 Januari'])</div>
      @include('partials.input', ['name' => 'message', 'label' => 'Kebutuhan Anda', 'type' => 'textarea', 'required' => true, 'hint' => 'Jenis pekerjaan, jenis dan berat muatan, volume, atau kapasitas alat'])
      <div class="two">@include('partials.input', ['name' => 'name', 'label' => 'Nama', 'required' => true, 'auto' => 'name'])@include('partials.input', ['name' => 'company', 'label' => 'Perusahaan', 'required' => true, 'auto' => 'organization'])</div>
      <div class="two">@include('partials.input', ['name' => 'phone', 'label' => 'Telepon atau WhatsApp', 'type' => 'tel', 'required' => true, 'auto' => 'tel'])@include('partials.input', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'auto' => 'email'])</div>
      <div><button class="btn" type="submit">Kirim permintaan</button></div>
    </form>@endif
  </div>
  <aside class="flow">
    <section><h2>Setelah Anda mengirim</h2><ol class="steps" style="margin-top:0"><li><h3>Tim PCS menghubungi Anda</h3><div class="prose">Untuk memastikan detail pekerjaan dan lokasi.</div></li><li><h3>Kami siapkan rekomendasi</h3><div class="prose">Unit, armada, atau gudang yang sesuai.</div></li><li><h3>Penawaran dikirim</h3><div class="prose">Lengkap dengan cakupan dan ketentuannya.</div></li></ol></section>
    <section class="contact-box"><h2 style="font-size:1.1rem;margin-bottom:8px">Lebih cepat lewat WhatsApp?</h2>@foreach (setting('whatsapp', []) as $c)<a class="btn btn-line btn-sm" href="{{ wa_link($c['number'], 'Halo '.$c['name'].', saya ingin meminta penawaran.') }}" target="_blank" rel="noopener">{{ $c['name'] }}</a>@endforeach</section>
  </aside>
</div></div>
@endsection
