@extends('admin.layout')
@section('title', (string) ($record->exists ? $resource->title($record) : 'Tambah '.$resource->singular))
@include('admin.icons')
@section('content')
@php $new = ! $record->exists; $side = $fields->get('side', collect()); @endphp
<div class="title"><div><p style="margin:0 0 6px"><a href="{{ route('admin.resource.index', $resource->key) }}">{{ $resource->label }}</a></p><h1>{{ $new ? 'Tambah '.$resource->singular : $resource->title($record) }}</h1></div>
@if (!$new && ($url = $resource->publicUrl($record)))<a class="btn alt" href="{{ $url }}" target="_blank">{{ icon('external-link', 17) }}Lihat di situs</a>@endif</div>
<form id="edit-form" method="post" enctype="multipart/form-data" action="{{ $new ? route('admin.resource.store', $resource->key) : route('admin.resource.update', [$resource->key, $record->getKey()]) }}">
  @csrf @unless ($new) @method('put') @endunless
  <div class="{{ $side->isNotEmpty() ? 'edit' : '' }}">
    <div class="panel">@foreach ($fields->get('main', []) as $field)@include('admin.field')@endforeach</div>
    @if ($side->isNotEmpty())<div class="panel sidecol">@foreach ($side as $field)@include('admin.field')@endforeach</div>@endif
  </div>
  <div class="savebar"><button class="btn">Simpan</button><span class="dirty"></span></div>
</form>
@if (!$new && $resource->canDelete($record))<form method="post" style="margin-top:28px" action="{{ route('admin.resource.destroy', [$resource->key, $record->getKey()]) }}" data-confirm="Hapus “{{ $resource->title($record) }}”? Tindakan ini tidak bisa dibatalkan.">@csrf @method('delete')<button class="btn danger">Hapus {{ $resource->singular }}</button></form>@endif
@endsection
