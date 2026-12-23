<section>
  @if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif
  @php $n = count($s['items'] ?? []); @endphp
  <div class="gallery {{ $n === 1 ? 'few one' : ($n <= 3 ? 'few' : '') }}">
    @foreach ($s['items'] ?? [] as $i)@if (!empty($i['image']))<button type="button" data-peek data-full="{{ media($i['image']) }}" data-alt="{{ $i['alt'] ?? '' }}" aria-label="Perbesar foto{{ !empty($i['alt']) ? ': '.$i['alt'] : '' }}"><img {!! pic($i['image'], '(max-width:620px) 92vw, 300px') !!} alt="{{ $i['alt'] ?? '' }}" loading="lazy"></button>@endif @endforeach
  </div>
</section>
