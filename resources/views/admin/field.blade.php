@php
    $input = str_replace('.', '__', $field->name);
    $default = $record && $record->exists ? data_get($record, $field->name) : (data_get($record, $field->name) ?? $field->default);
    $raw = old($input, $default);
    $err = $errors->first($input);
    $id = 'i-'.$input;
    $req = $field->required ? 'required' : '';
@endphp
<div class="fld">
@if ($field->type === 'toggle')
  <input type="hidden" name="{{ $input }}" value="0"><label class="check"><input type="checkbox" name="{{ $input }}" value="1" @checked($raw)>{{ $field->label }}</label>
@else
  <label @unless (in_array($field->type, ['image', 'icon', 'repeater', 'sections', 'multiselect'])) for="{{ $id }}" @endunless>{{ $field->label }}</label>
  @switch($field->type)
    @case('textarea')<textarea id="{{ $id }}" name="{{ $input }}" rows="3" {{ $req }}>{{ $raw }}</textarea>@break
    @case('richtext')<textarea id="{{ $id }}" name="{{ $input }}" data-editor rows="16">{{ $raw }}</textarea>@break
    @case('select')<select id="{{ $id }}" name="{{ $input }}" {{ $req }}>@unless ($field->required)<option value="">Tidak ada</option>@endunless @foreach ($field->options as $k => $l)<option value="{{ $k }}" @selected((string) $raw === (string) $k)>{{ $l }}</option>@endforeach</select>@break
    @case('multiselect')@php $picked = old($input) ?? ($raw instanceof \Illuminate\Support\Collection ? $raw->modelKeys() : (array) $raw); @endphp<div class="checks">@foreach ($field->options as $k => $l)<label class="check"><input type="checkbox" name="{{ $input }}[]" value="{{ $k }}" @checked(in_array($k, $picked))>{{ $l }}</label>@endforeach</div>@break
    @case('image')<div data-image="{{ $input }}" data-value="{{ $raw }}"></div>@break
    @case('icon')<div data-icon="{{ $input }}" data-value="{{ $raw }}"></div>@break
    @case('repeater')@case('sections')<div data-json="{{ json_encode($field->schema()) }}"><input type="hidden" name="{{ $input }}" value="{{ is_string($raw) ? $raw : json_encode($raw ?: []) }}"></div>@break
    @case('file')@if ($default)<p style="margin-bottom:8px"><a href="/documents/{{ $default }}" target="_blank">{{ $default }}</a></p>@endif<input id="{{ $id }}" type="file" name="{{ $input }}" {{ $req }}>@break
    @case('password')<input id="{{ $id }}" type="password" name="{{ $input }}" autocomplete="new-password" {{ $req }}>@break
    @case('number')<input id="{{ $id }}" type="number" min="0" name="{{ $input }}" value="{{ $raw ?? 0 }}">@break
    @case('date')<input id="{{ $id }}" type="date" name="{{ $input }}" value="{{ $raw instanceof \DateTimeInterface ? $raw->format('Y-m-d') : $raw }}" {{ $req }}>@break
    @case('datetime')<input id="{{ $id }}" type="datetime-local" name="{{ $input }}" value="{{ $raw instanceof \DateTimeInterface ? $raw->format('Y-m-d\TH:i') : $raw }}" {{ $req }}>@break
    @default<input id="{{ $id }}" type="{{ $field->type === 'email' ? 'email' : 'text' }}" name="{{ $input }}" value="{{ $raw }}" {{ $req }} @if ($field->type === 'slug') data-slug @endif>
  @endswitch
@endif
@if ($err)<p class="err">{{ $err }}</p>@endif
@if ($field->help)<p class="help">{{ $field->help }}</p>@endif
</div>
