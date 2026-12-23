<button class="ask" type="button" aria-expanded="false" aria-controls="asisten">{{ icon('message-circle', 24) }}<span>HaloPCS</span></button>
<section class="chat" id="asisten" aria-label="HaloPCS" data-starters="{{ json_encode(array_map(fn ($t) => \App\Support\Tr::text($t), \App\Support\Assistant::starters())) }}" data-api="{{ \App\Support\Tr::lang() === 'id' ? '' : '/'.\App\Support\Tr::lang() }}/asisten" hidden>
  <header>
    <span class="chat-mark">{{ icon('message-circle', 24) }}</span>
    <div><h2>HaloPCS</h2><p>Asisten otomatis, siap 24 jam</p></div>
    <button type="button" data-reset aria-label="Mulai percakapan baru" title="Mulai baru">{{ icon('reset', 19) }}</button>
    <button type="button" data-close aria-label="Tutup HaloPCS">{{ icon('x', 20) }}</button>
  </header>
  <div class="chat-log" role="log" aria-live="polite" tabindex="0" aria-label="Percakapan"></div>
  <div class="chat-box">
    <textarea rows="1" maxlength="300" aria-label="Tulis pertanyaan" placeholder="Tulis pertanyaan Anda"></textarea>
    <button type="button" data-send aria-label="Kirim">{{ icon('arrow-up', 22) }}</button>
  </div>
</section>
