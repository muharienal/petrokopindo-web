@php
    $type ??= 'text'; $required ??= false; $hint ??= null; $rows ??= null; $value ??= '';
    $id = 'f-'.$name; $err = $errors->first($name);
    $attrs = 'id="'.e($id).'" name="'.e($name).'"'.($required ? ' required' : '').($err ? ' aria-invalid="true"' : '').($err || $hint ? ' aria-describedby="'.e($id).'-d"' : '').(isset($auto) ? ' autocomplete="'.e($auto).'"' : '');
@endphp
<div class="f">
  <label for="{{ $id }}">{{ $label }} @unless ($required)<span class="opt">(opsional)</span>@endunless</label>
  @if ($type === 'textarea')<textarea {!! $attrs !!} rows="{{ $rows ?? 5 }}">{{ old($name, $value) }}</textarea>
  @elseif ($type === 'select')<select {!! $attrs !!}><option value="">Pilih</option>@foreach ($options as $group => $opt)@if (is_iterable($opt))<optgroup label="{{ $group }}">@foreach ($opt as $o)<option @selected(old($name, $value) === $o)>{{ $o }}</option>@endforeach</optgroup>@else<option @selected(old($name, $value) === $opt)>{{ $opt }}</option>@endif @endforeach</select>
  @else<input type="{{ $type }}" {!! $attrs !!} value="{{ $type === 'file' ? '' : old($name, $value) }}" {!! $extra ?? '' !!}>@endif
  @if ($err)<p class="err" id="{{ $id }}-d">{{ $err }}</p>@elseif ($hint)<span class="hint" id="{{ $id }}-d">{{ $hint }}</span>@endif
</div>
