@extends('layout')
@section('title', (string) ($page->meta_title ?: $page->title))
@section('description', (string) ($page->meta_description))
@php $track = session('wbs_track'); @endphp
@section('content')
@include('partials.top', ['title' => $page->title, 'summary' => $page->summary, 'image' => $page->hero_image, 'crumbs' => [['Perusahaan', '/profil-pcs']], 'slot' => '<div class="btns"><a class="btn btn-white" href="#formulir">Buat laporan</a><a class="btn btn-glass" href="#lacak">Lacak laporan</a></div>'])
<div class="wrap section two-col">
  <div>@include('partials.sections', ['sections' => $page->sections])</div>
  <aside class="aside">
    <div class="contact-box" id="lacak">
      <h2>Lacak laporan</h2>
      @if ($track)<div class="ok" role="status" style="background:#fff"><strong>{{ $track['status'] }}</strong><br>Diterima {{ $track['date'] }}, diperbarui {{ $track['updated'] }}.@if ($track['response'])<br><br>{!! nl2br(e($track['response'])) !!}@endif</div>
      @elseif ($track === false)<div class="bad" role="alert">Kode tidak ditemukan. Periksa lagi 16 karakter kode Anda.</div>@endif
      <form class="form" method="post" action="{{ route('wbs.track') }}">@csrf @include('partials.input', ['name' => 'code', 'label' => 'Kode lacak', 'required' => true, 'extra' => 'placeholder="XXXX-XXXX-XXXX-XXXX" autocomplete="off"'])<button class="btn">Lihat status</button></form>
    </div>
    <div class="prose" style="font-size:1rem"><p>Bisa juga lewat email ke <a href="mailto:audit.internal.pcs@gmail.com">audit.internal.pcs@gmail.com</a>. Perlu diingat, email memperlihatkan alamat pengirim.</p></div>
  </aside>
</div>
<div class="air" id="formulir"><div class="wrap section narrow"><div class="form-card">
  @if ($code = session('wbs_code'))
    <div class="ok" role="status" style="background:#fff"><h2 style="font-size:1.5rem">Laporan diterima</h2><p style="margin-top:12px">Simpan kode ini untuk melihat status laporan. Demi kerahasiaan, kode tidak bisa ditampilkan lagi atau dikirim ulang.</p><span class="code notranslate">{{ $code }}</span><button class="btn btn-line btn-sm" type="button" data-copy="{{ $code }}">{{ icon('copy', 18) }}<span>Salin kode</span></button></div>
  @else
    <h2 style="margin-bottom:14px">Buat laporan</h2>
    <p class="lead" style="margin-bottom:28px">Laporan dienkripsi dan hanya bisa dibuka auditor internal. Nama dan kontak boleh dikosongkan.</p>
    @include('partials.errors')
    <form class="form" method="post" action="{{ route('wbs') }}" enctype="multipart/form-data" data-once autocomplete="off">@csrf @include('partials.trap')
      @include('partials.input', ['name' => 'category', 'label' => 'Jenis pelanggaran', 'type' => 'select', 'required' => true, 'options' => \App\Http\Controllers\FormController::WBS_CATEGORIES])
      @include('partials.input', ['name' => 'what', 'label' => 'Apa yang terjadi?', 'type' => 'textarea', 'required' => true, 'rows' => 3])
      @include('partials.input', ['name' => 'who', 'label' => 'Siapa yang diduga terlibat?', 'required' => true])
      <div class="two">@include('partials.input', ['name' => 'when', 'label' => 'Kapan terjadi?', 'required' => true])@include('partials.input', ['name' => 'where', 'label' => 'Di mana?', 'required' => true])</div>
      @include('partials.input', ['name' => 'how', 'label' => 'Bagaimana kronologinya?', 'type' => 'textarea', 'required' => true, 'rows' => 7])
      @include('partials.input', ['name' => 'why', 'label' => 'Mengapa terjadi, jika diketahui?', 'type' => 'textarea', 'rows' => 2])
      <div class="f"><label for="files">Bukti pendukung <span class="opt">(opsional)</span></label><input type="file" id="files" name="files[]" multiple accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx,.mp3,.m4a,.mp4"><span class="hint">Maksimal 5 berkas, masing-masing 20 MB. Foto dan dokumen bisa menyimpan nama atau lokasi pembuatnya. Hapus info itu dulu kalau Anda ingin tetap anonim.</span>@foreach ($errors->get('files*') as $list)@foreach ((array) $list as $m)<p class="err">{{ $m }}</p>@endforeach @endforeach</div>
      <div class="two">@include('partials.input', ['name' => 'reporter', 'label' => 'Nama Anda'])@include('partials.input', ['name' => 'contact', 'label' => 'Kontak Anda'])</div>
      <div><button class="btn" type="submit">Kirim laporan</button></div>
    </form>
  @endif
</div></div></div>
@endsection
