@php
    $user = auth()->user();
    $registry = \App\Admin\Registry::all();
    $here = request()->route('key');
    $groups = [
        'Isi situs' => ['halaman' => 'file-text', 'layanan' => 'boxes', 'solusi' => 'target', 'alat-berat' => 'forklift', 'artikel' => 'newspaper', 'kategori' => 'tags', 'dokumen' => 'folder', 'klien' => 'handshake', 'terjemahan' => 'globe'],
        'HaloPCS' => ['asisten' => 'message-circle', 'pertanyaan' => 'circle-help'],
        'Karier' => ['lowongan' => 'briefcase'],
        'Sistem' => ['menu' => 'list', 'pengalihan' => 'shuffle', 'pengguna' => 'user-cog'],
    ];
    $newInquiries = Gate::allows('content') ? \App\Models\Inquiry::where('status', 'baru')->count() : 0;
    $newApplications = Gate::allows('manage') ? \App\Models\JobApplication::where('status', 'baru')->count() : 0;
    // Data dari formulir lama tetap bisa dibuka selama masih ada
    $hasInquiries = \App\Models\Inquiry::exists();
    $hasApplications = \App\Models\JobApplication::exists();
    $nav = fn ($url, $label, $icon, $active, $badge = 0) => '<a href="'.e($url).'"'.($active ? ' aria-current="page"' : '').'>'.icon($icon, 19).e($label).($badge ? '<b>'.$badge.'</b>' : '').'</a>';
@endphp
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title') | CMS PCS</title>
<link rel="icon" href="/favicon.png">
<link rel="stylesheet" href="/assets/vendor/jodit/jodit.min.css">
<link rel="stylesheet" href="{{ asset_v('assets/css/admin.css') }}">
</head>
<body>
<div class="shell">
  <nav class="side" aria-label="Menu CMS">
    <img src="{{ media(setting('logo_light')) }}" alt="PCS">
    @can('wbs')
      {!! $nav(route('admin.wbs.index'), 'Laporan pelanggaran', 'shield-check', request()->routeIs('admin.wbs.*')) !!}
    @else
      {!! $nav(route('admin.dashboard'), 'Ringkasan', 'layout-dashboard', request()->routeIs('admin.dashboard')) !!}
      @if ($hasInquiries){!! $nav(route('admin.inquiries.index'), 'Pesan masuk', 'inbox', request()->routeIs('admin.inquiries.*'), $newInquiries) !!}@endif
      @foreach ($groups as $label => $keys)
        @php $visible = collect($keys)->filter(fn ($i, $k) => Gate::allows($registry[$k]->ability)); @endphp
        @if ($visible->isNotEmpty())<h2>{{ $label }}</h2>
          @foreach ($visible as $k => $i){!! $nav(route('admin.resource.index', $k), $registry[$k]->label, $i, $here === $k) !!}@endforeach
          @if ($label === 'Isi situs'){!! $nav(route('admin.media.index'), 'Gambar', 'image', request()->routeIs('admin.media.*')) !!}@endif
          @if ($label === 'Karier' && $hasApplications)@can('manage'){!! $nav(route('admin.applications.index'), 'Lamaran masuk', 'users', request()->routeIs('admin.applications.*'), $newApplications) !!}@endcan @endif
          @if ($label === 'Sistem'){!! $nav(route('admin.settings'), 'Pengaturan', 'settings', request()->routeIs('admin.settings')) !!}@endif
        @endif
      @endforeach
    @endcan
  </nav>
  <div>
    <header class="topbar">
      <button class="btn alt sm menu-btn" type="button">{{ icon('menu', 18) }}Menu</button>
      <a href="/" target="_blank">Lihat situs</a><a href="{{ route('admin.profile') }}">{{ $user->name }}</a>
      <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="link">Keluar</button></form>
    </header>
    <main class="main">
      @if (session('ok'))<div class="flash" role="status">{{ session('ok') }}</div>@endif
      @if ($errors->any())<div class="flash bad" role="alert"><strong>Belum tersimpan.</strong><ul>@foreach ($errors->all() as $m)<li>{{ $m }}</li>@endforeach</ul></div>@endif
      @yield('content')
    </main>
  </div>
</div>
@can('content')
<dialog id="picker"><div class="dlg"><header><input type="search" placeholder="Cari gambar" aria-label="Cari gambar"><label class="btn"><span class="up-label">Unggah gambar</span><input type="file" accept="image/jpeg,image/png,image/webp" hidden></label><button class="btn alt" type="button" data-close>Tutup</button></header><div class="grid"></div><footer hidden><button class="btn alt" type="button">Muat lebih banyak</button></footer></div></dialog>
<dialog id="icon-picker"><div class="dlg"><header><h2 style="flex:1">Pilih ikon</h2><button class="btn alt" type="button" data-close>Tutup</button></header><div class="grid icons"></div></div></dialog>
@endcan
@stack('icons')
<script src="/assets/vendor/jodit/jodit.min.js"></script>
<script src="{{ asset_v('assets/js/admin.js') }}"></script>
</body>
</html>
