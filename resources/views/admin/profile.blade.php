@extends('admin.layout')
@section('title', 'Profil')
@section('content')
<div class="title"><h1>Profil saya</h1></div>
<form method="post" class="panel" style="max-width:520px">@csrf @method('put')
<div class="fld"><label for="name">Nama</label><input id="name" type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required></div>
<div class="fld"><span class="lbl">Email</span>{{ auth()->user()->email }}</div>
<div class="fld"><label for="cp">Password sekarang</label><input id="cp" type="password" name="current_password" autocomplete="current-password"><p class="help">Isi hanya kalau ingin mengganti password.</p></div>
<div class="fld"><label for="p1">Password baru</label><input id="p1" type="password" name="password" autocomplete="new-password"><p class="help">Minimal 10 karakter, berisi huruf dan angka.</p></div>
<div class="fld"><label for="p2">Ulangi password baru</label><input id="p2" type="password" name="password_confirmation" autocomplete="new-password"></div>
<button class="btn">Simpan</button></form>
@endsection
