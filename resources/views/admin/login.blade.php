<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>Masuk | CMS PCS</title><link rel="icon" href="/favicon.png"><link rel="stylesheet" href="{{ asset_v('assets/css/admin.css') }}"></head>
<body><div class="login"><main>
<img src="{{ media(setting('logo')) }}" alt="{{ setting('site_name') }}">
<h1>Masuk ke CMS</h1>
@if ($errors->any())<div class="flash bad" role="alert">{{ $errors->first() }}</div>@endif
<form method="post" action="{{ route('login') }}">@csrf
<div class="fld"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></div>
<div class="fld"><label for="password">Password</label><input id="password" type="password" name="password" required autocomplete="current-password"></div>
<div class="fld"><label class="check"><input type="checkbox" name="remember" value="1">Tetap masuk di perangkat ini</label></div>
<button class="btn">Masuk</button></form>
</main><div class="photo" style="background-image:url('/media/pcs-building-solusi-sarana-logistik-petrokopindo.webp')"></div></div></body></html>
