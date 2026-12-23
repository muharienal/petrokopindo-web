@if ($forklifts->isNotEmpty())
<section class="section picker" data-picker>
  <div class="wrap picker-grid">
    <div>
      <h2><label for="beban">{{ ($page->data['picker_title'] ?? '') ?: 'Berapa berat muatan Anda?' }}</label></h2>
      <output class="load" for="beban"><b data-load>4,0</b> ton</output>
      <input type="range" id="beban" min="0.5" max="{{ $forklifts->last()['load'] }}" step="0.1" value="4" aria-describedby="beban-teks">
      <div class="ticks" aria-hidden="true"><span>0,5 ton</span><span>{{ str_replace('.', ',', $forklifts->last()['load']) }} ton</span></div>
      <p id="beban-teks">{{ $page->data['picker_text'] ?? '' }}</p>
    </div>
    <div class="picker-view">
      @foreach ($forklifts as $f)
        <article class="pick" data-max="{{ $f['load'] }}" @if (! $loop->first) hidden @endif>
          <span class="pick-size" aria-hidden="true">{{ $f['page']->data['capacity'] ?? '' }}</span>
          <img {!! pic($f['page']->image, '(max-width:900px) 92vw, 620px') !!} alt="{{ $f['page']->title }}" loading="lazy">
          <div class="pick-info">
            <h3>{{ preg_replace('/^Sewa /', '', $f['page']->title) }}</h3>
            <div class="btns"><a class="btn btn-sm" href="/minta-penawaran?layanan={{ rawurlencode($f['page']->title) }}">Minta penawaran</a><a class="btn btn-line btn-sm" href="{{ $f['page']->url }}">Lihat detail</a></div>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>
@endif
