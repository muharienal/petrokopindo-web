(() => {
  const chat = document.querySelector('.chat');
  if (!chat) return;
  const $ = (s) => chat.querySelector(s);
  const log = $('.chat-log'), input = $('textarea'), send = $('[data-send]'), launcher = document.querySelector('.ask');
  const home = document.querySelector('[data-chat-home]');
  const API = chat.dataset.api, KEY = 'halopcs' + API.replace(/\W|asisten/g, '-'), LIMIT = 40;
  let state = { log: [], context: null, open: false }, flow = null, busy = false, last = null;

  // Penyimpanan bisa ditolak browser. Percakapan tetap jalan, hanya tidak berlanjut di halaman berikutnya.
  try { state = Object.assign(state, JSON.parse(sessionStorage.getItem(KEY))); } catch {}
  const save = () => { try { sessionStorage.setItem(KEY, JSON.stringify(state)); } catch {} };

  const el = (tag, cls, text) => {
    const e = document.createElement(tag);
    if (cls) e.className = cls;
    if (text !== undefined) e.textContent = text;
    return e;
  };
  const svg = (d) => {
    const s = document.createElementNS('http://www.w3.org/2000/svg', 'svg'), p = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    Object.entries({ viewBox: '0 0 24 24', width: 18, height: 18, fill: 'none', stroke: 'currentColor', 'stroke-width': 1.8, 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'aria-hidden': 'true' }).forEach(([k, v]) => s.setAttribute(k, v));
    p.setAttribute('d', d);
    s.append(p);
    return s;
  };
  const ICON = {
    wa: 'M4 20l1.3-4A8 8 0 1 1 8 18.700L4 20zM9 9.500c.3 2.700 2.800 5.200 5.500 5.500l1-1.600-2-1.200-1 .8a5 5 0 0 1-1.500-1.500l.8-1-1.200-2L9 9.500z',
    tel: 'M5 4h4l1.500 5-2.200 1.500a12 12 0 0 0 5.200 5.200L15 13.500l5 1.500v4a1.500 1.500 0 0 1-1.500 1.500A15.500 15.500 0 0 1 3.500 5.500 1.500 1.500 0 0 1 5 4z',
    mail: 'M4 6h16v12H4zM4 7l8 6 8-6',
  };
  const safe = (url) => /^(\/(?!\/)|https:\/\/|tel:|mailto:)/.test(url || '');

  // Teks dari server selalu dipasang sebagai teks biasa, tidak pernah sebagai HTML
  const write = (box, text) => {
    let list = null;
    String(text).split('\n').forEach((line) => {
      const m = line.match(/^(•|\d+\.)\s*(.+)$/);
      if (!m) { list = null; if (line.trim()) box.append(el('p', '', line)); return; }
      const tag = m[1] === '•' ? 'ul' : 'ol';
      if (!list || list.tagName.toLowerCase() !== tag) { list = el(tag); box.append(list); }
      list.append(el('li', '', m[2]));
    });
  };

  const show = (m, fresh) => {
    log.querySelectorAll('.quick-asks').forEach((q) => q.remove());
    const box = el('div', 'msg ' + m.who + (fresh ? ' new' : ''));
    if (m.who === 'me') box.textContent = m.text;
    else {
      const bubble = el('div', 'bubble');
      if (m.title) bubble.append(el('strong', '', m.title));
      write(bubble, m.text);
      box.append(bubble);
      const links = (m.links || []).filter((l) => safe(l.url));
      if (links.length) {
        const wrap = el('div', 'chat-links');
        links.forEach((l) => {
          const a = el('a', '', l.label);
          a.href = l.url;
          if (/^https:/.test(l.url)) { a.target = '_blank'; a.rel = 'noopener'; }
          a.append(svg('M7 17 17 7M9 7h8v8'));
          wrap.append(a);
        });
        box.append(wrap);
      }
      const people = (m.contacts || []).filter((c) => safe(c.url));
      if (people.length) {
        const wrap = el('div', 'contacts');
        people.forEach((c) => {
          const a = el('a'), icon = el('span'), text = el('span');
          a.href = c.url;
          if (c.type === 'wa') { a.target = '_blank'; a.rel = 'noopener'; }
          icon.append(svg(ICON[c.type] || ICON.tel));
          text.append(el('b', '', c.name), el('small', '', [c.role, c.label].filter(Boolean).join(', ')));
          a.append(icon, text, el('i', '', { wa: T('Chat'), tel: T('Telepon'), mail: T('Tulis') }[c.type] || T('Buka')));
          wrap.append(a);
        });
        box.append(wrap);
      }
    }
    log.append(box);
    if (m.who === 'bot' && m.suggestions?.length) {
      const wrap = el('div', 'quick-asks');
      m.suggestions.forEach((s) => {
        const b = el('button', '', s);
        b.type = 'button';
        b.addEventListener('click', () => submit(s));
        wrap.append(b);
      });
      log.append(wrap);
    }
    return box;
  };
  const scroll = (box) => {
    // Jawaban panjang dibaca dari awal, jadi awalnya yang ditampilkan
    const top = box ? Math.min(box.offsetTop - log.offsetTop - 14, log.scrollHeight) : log.scrollHeight;
    log.scrollTo({ top: box && box.offsetHeight + 80 > log.clientHeight ? top : log.scrollHeight, behavior: document.documentElement.classList.contains('motion') ? 'smooth' : 'auto' });
  };
  // Isi laporan pelanggaran tidak pernah disimpan di perangkat
  const add = (m) => {
    if (!flow?.secret && !m.secret) { state.log.push(m); state.log = state.log.slice(-LIMIT); save(); }
    scroll(show(m, true));
  };
  const say = (text, more = {}) => add({ who: 'bot', text, ...more });

  const post = async (url, data) => {
    const r = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json' }, body: JSON.stringify(data) });
    if (!r.ok) throw Object.assign(new Error(r.status), { status: r.status });
    return r.json();
  };
  const work = async (job) => {
    busy = true; send.disabled = true;
    const wait = el('div', 'msg bot'), dots = el('div', 'bubble typing');
    dots.append(el('i'), el('i'), el('i'));
    wait.append(dots);
    log.append(wait);
    scroll();
    try {
      const [out] = await Promise.all([job(), new Promise((ok) => setTimeout(ok, 380))]);
      wait.remove();
      return out;
    } catch (e) {
      wait.remove();
      say(e.status === 429 ? T('Pesannya terlalu cepat. Tunggu sebentar, lalu coba lagi.') : T('Jawaban belum bisa dimuat. Periksa koneksi internet Anda, lalu coba lagi.'), { suggestions: last ? [T('Coba lagi')] : [] });
      return null;
    } finally { busy = false; send.disabled = false; }
  };

  // ------------------------------------------------------------ Percakapan bertahap
  const SKIP = T('Lewati');
  const steps = {
    penawaran: (a) => [
      { key: 'service', ask: T('Layanan atau unit apa yang Anda butuhkan?'), options: a.options, value: a.service },
      { key: 'location', ask: T('Di mana lokasi pekerjaannya? Untuk angkutan, tulis titik muat dan tujuannya.') },
      { key: 'schedule', ask: T('Kapan dan berapa lama? Contoh: 10 hari mulai 5 Januari.'), options: [T('Belum pasti')] },
      { key: 'detail', ask: T('Ceritakan singkat pekerjaannya, misalnya jenis dan berat muatan.'), optional: true },
    ],
    lapor: (a) => [
      { key: 'category', ask: T('Apa jenis pelanggarannya?'), options: a.options, strict: true },
      { key: 'what', ask: T('Apa yang terjadi?') },
      { key: 'who', ask: T('Siapa yang diduga terlibat?') },
      { key: 'when', ask: T('Kapan kejadiannya?') },
      { key: 'where', ask: T('Di mana kejadiannya?') },
      { key: 'how', ask: T('Bagaimana urutan kejadiannya? Tulis selengkap mungkin.') },
      { key: 'reporter', ask: T('Nama Anda, jika bersedia disebutkan.'), optional: true },
      { key: 'contact', ask: T('Kontak yang bisa dihubungi auditor, jika bersedia.'), optional: true },
      { key: 'sure', ask: T('Laporan siap dikirim ke auditor internal. Kirim sekarang?'), options: [T('Kirim laporan')], strict: true },
    ],
    lacak: () => [{ key: 'code', silent: true }],
  };
  const next = () => {
    while (flow.list[flow.at]?.value) { flow.data[flow.list[flow.at].key] = flow.list[flow.at].value; flow.at++; }
    const step = flow.list[flow.at];
    if (!step) return finish();
    input.maxLength = flow.secret ? 5000 : 300;
    if (!step.silent) say(step.ask, { suggestions: [...(step.options || []), ...(step.optional ? [SKIP] : []), T('Batal')] });
  };
  const start = (a) => {
    if (!steps[a.type]) return;
    flow = { type: a.type, list: steps[a.type](a), at: 0, data: {}, secret: a.type !== 'penawaran' };
    next();
  };
  const stop = () => { flow = null; input.maxLength = 300; };
  const finish = async () => {
    const { type, data } = flow;
    if (type === 'penawaran') {
      const r = await work(() => post(API + '/penawaran', data));
      stop();
      if (r) { state.context = r.context; add({ who: 'bot', ...r }); }
      return;
    }
    if (type === 'lapor') {
      delete data.sure;
      const r = await work(() => post(API + '/lapor', data));
      if (!r) { flow.at--; return say(T('Laporan belum terkirim. Isinya masih ada di sini, coba kirim lagi.'), { suggestions: [T('Kirim laporan'), T('Batal')] }); }
      say([T('Laporan diterima.'), T('Simpan kode ini untuk melihat statusnya:') + ' ' + r.code, T('Demi kerahasiaan, kode tidak bisa ditampilkan lagi.'), T('Bukti berupa berkas bisa dikirim ke audit.internal.pcs@gmail.com. Sertakan kode laporan, dan ingat bahwa email memperlihatkan alamat pengirim.')].join('\n'), { title: T('Terima kasih') });
      return stop();
    }
    const r = await work(() => post(API + '/lacak', data));
    if (r) say(r.found ? `${T('Status')}: ${r.status}\n${T('Diterima')} ${r.date}, ${T('diperbarui')} ${r.updated}.` + (r.response ? '\n' + r.response : '') : T('Kode tidak ditemukan. Periksa lagi 16 karakter kode Anda.'), { title: r.found ? T('Laporan Anda') : undefined, suggestions: r.found ? [] : [T('Lacak laporan')] });
    stop();
  };
  const answer = (text) => {
    const step = flow.list[flow.at];
    if (/^(batal|berhenti|stop|cancel|取消)$/i.test(text) || text === T('Batal')) {
      const secret = flow.secret;
      stop();
      return say(T('Baik, saya batalkan. Ada lagi yang bisa saya bantu?'), { secret, suggestions: starters.slice(0, 3) });
    }
    if (step.strict && !step.options.includes(text)) return say(T('Pilih salah satu jawaban di bawah ini.'), { suggestions: [...step.options, T('Batal')] });
    if (!(step.optional && text === SKIP)) flow.data[step.key] = text;
    flow.at++;
    next();
  };

  const starters = JSON.parse(chat.dataset.starters || '[]');
  const submit = async (text) => {
    text = String(text).trim();
    if (!text || busy) return;
    if (text === T('Coba lagi') && last) text = last; else add({ who: 'me', text });
    input.value = '';
    grow();
    if (flow) return answer(text);
    last = text;
    const r = await work(() => post(API, { question: text.slice(0, 300), context: state.context }));
    if (!r) return;
    last = null;
    state.context = r.context || state.context;
    const { action, ...m } = r;
    const secret = action && action.type !== 'penawaran';
    add({ who: 'bot', ...m, secret });
    if (action) start(action);
  };

  // ------------------------------------------------------------ Buka, tutup, tulis
  const phone = matchMedia('(max-width:600px)');
  const greet = () => { if (!log.children.length) say(T('Halo. Saya HaloPCS. Apa yang ingin Anda ketahui?'), { suggestions: starters }); };
  const open = (focus = true) => {
    // Animasi buka hanya saat tombolnya ditekan, tidak diulang di setiap halaman
    if (chat.hidden && focus) chat.classList.add('opening');
    chat.hidden = false;
    launcher.setAttribute('aria-expanded', 'true');
    if (!home) { state.open = true; save(); if (phone.matches) document.body.style.overflow = 'hidden'; }
    greet();
    scroll();
    if (focus && !phone.matches) input.focus({ preventScroll: true });
  };
  const close = () => {
    if (home) return;
    chat.hidden = true;
    chat.classList.remove('opening');
    launcher.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
    state.open = false;
    save();
    launcher.focus({ preventScroll: true });
  };
  const ask = (q) => {
    open();
    if (home) chat.scrollIntoView({ block: 'center', behavior: 'smooth' });
    if (q) { if (flow) stop(); submit(q); }
  };
  const grow = () => { input.style.height = 'auto'; input.style.height = Math.min(input.scrollHeight + 2, 110) + 'px'; };

  launcher.addEventListener('click', () => open());
  $('[data-close]').addEventListener('click', close);
  $('[data-reset]').addEventListener('click', () => { stop(); last = null; state = { log: [], context: null, open: state.open }; save(); log.replaceChildren(); greet(); });
  send.addEventListener('click', () => submit(input.value));
  input.addEventListener('input', grow);
  input.addEventListener('keydown', (e) => { if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) { e.preventDefault(); submit(input.value); } });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !chat.hidden && chat.contains(document.activeElement)) close(); });

  // Semua tautan "tanya" di halaman membuka asisten, tanpa pindah halaman
  document.addEventListener('click', (e) => {
    const a = e.target.closest('a[href]');
    if (!a || e.defaultPrevented || e.ctrlKey || e.metaKey || e.shiftKey || e.button) return;
    const u = new URL(a.href, location.href);
    if (u.origin !== location.origin || !/^(\/(en|zh))?\/hubungi-pcs\/?$/.test(u.pathname)) return;
    const q = u.searchParams.get('tanya');
    if (!q && !a.hasAttribute('data-ask')) return;
    e.preventDefault();
    const burger = document.querySelector('.burger[aria-expanded=true]');
    if (burger) burger.click();
    ask(q);
  });

  // Papan ketik HP mengecilkan layar, percakapan ikut menyesuaikan
  window.visualViewport?.addEventListener('resize', () => { chat.style.setProperty('--vvh', visualViewport.height + 'px'); if (!chat.hidden) scroll(); });

  state.log.forEach((m) => show(m));
  if (home) {
    home.append(chat);
    chat.classList.add('inline');
    document.body.classList.add('chat-page');
    open(false);
  } else if (state.open && !phone.matches) open(false);
  const q = new URLSearchParams(location.search).get('tanya');
  if (home && q) { history.replaceState(null, '', location.pathname); submit(q); }
})();
