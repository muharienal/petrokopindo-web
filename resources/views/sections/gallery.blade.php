<section>
  @if (!empty($s['heading']))<h2>{{ $s['heading'] }}</h2>@endif
  <div class="gallery">
    @foreach ($s['items'] ?? [] as $i)@if (!empty($i['image']))<button type="button" data-full="{{ media($i['image']) }}" data-alt="{{ $i['alt'] ?? '' }}" aria-label="Perbesar foto{{ !empty($i['alt']) ? ': '.$i['alt'] : '' }}"><img src="{{ media($i['image']) }}" alt="{{ $i['alt'] ?? '' }}" loading="lazy"></button>@endif @endforeach
  </div>
</section>
