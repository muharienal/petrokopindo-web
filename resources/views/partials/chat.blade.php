<button class="ask" type="button" aria-expanded="false" aria-controls="asisten">{{ icon('message-circle', 24) }}<span>Tanya PCS</span></button>
<section class="chat" id="asisten" aria-label="Asisten PCS" data-starters="{{ json_encode(\App\Support\Assistant::starters()) }}" hidden>
  <header>
    <span class="chat-mark">{{ icon('message-circle', 24) }}</span>
    <div><h2>Asisten PCS</h2><p>Asisten otomatis, siap 24 jam</p></div>
    <button type="button" data-reset aria-label="Mulai percakapan baru" title="Mulai baru">{{ icon('pencil', 19) }}</button>
    <button type="button" data-close aria-label="Tutup asisten">{{ icon('x', 20) }}</button>
  </header>
  <div class="chat-log" role="log" aria-live="polite" tabindex="0" aria-label="Percakapan"></div>
  <div class="chat-box">
    <textarea rows="1" maxlength="300" aria-label="Tulis pertanyaan" placeholder="Tulis pertanyaan Anda"></textarea>
    <button type="button" data-send aria-label="Kirim">{{ icon('arrow-up', 22) }}</button>
  </div>
</section>
