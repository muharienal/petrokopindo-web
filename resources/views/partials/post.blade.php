<article class="post">
  <a href="{{ $post->url }}" data-peek="Baca">
    @if ($post->image)<img {!! pic($post->image, '(max-width:620px) 92vw, (max-width:940px) 46vw, 560px') !!} alt="" loading="lazy">@endif
    <div><div class="meta"><time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->translatedFormat('j F Y') }}</time><span>{{ $post->categories->pluck('name')->join(', ') }}</span></div>
    <{{ $tag ?? "h3" }}>{{ $post->title }}</{{ $tag ?? "h3" }}>
    <p>{{ $post->excerpt }}</p></div>
  </a>
</article>
