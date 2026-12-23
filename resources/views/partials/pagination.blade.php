@if ($paginator->hasPages())
<nav class="pager" aria-label="Halaman">
  @unless ($paginator->onFirstPage())<a href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>@endunless
  @foreach ($elements as $element)
    @if (is_string($element))<span>{{ $element }}</span>@endif
    @if (is_array($element))
      @foreach ($element as $number => $url)
        @if ($number == $paginator->currentPage())<span aria-current="page">{{ $number }}</span>@else<a href="{{ $url }}">{{ $number }}</a>@endif
      @endforeach
    @endif
  @endforeach
  @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>@endif
</nav>
@endif
