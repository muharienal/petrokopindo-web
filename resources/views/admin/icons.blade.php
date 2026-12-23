@push('icons')
<script type="application/json" id="icon-data">{!! json_encode(collect(glob(resource_path('icons/*.svg')))->mapWithKeys(fn ($f) => [basename($f, '.svg') => (string) icon(basename($f, '.svg'), 20)]), JSON_HEX_TAG) !!}</script>
@endpush
