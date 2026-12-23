@extends('admin.layout')
@section('title', 'Pengaturan')
@include('admin.icons')
@section('content')
<div class="title"><h1>Pengaturan situs</h1></div>
@php $record = new \Illuminate\Support\Fluent($values); $record->exists = true; @endphp
<form id="edit-form" method="post">@csrf @method('put')
@foreach ($groups as $label => $fields)<section class="panel" style="max-width:780px"><h2>{{ $label }}</h2>@foreach ($fields as $field)@include('admin.field')@endforeach</section>@endforeach
<div class="savebar" style="max-width:780px"><button class="btn">Simpan</button><span class="dirty"></span></div>
</form>
@endsection
