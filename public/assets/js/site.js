(() => {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];

  // Menu
  const nav = $('#nav'), burger = $('.burger');
  burger?.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    burger.setAttribute('aria-expanded', open);
    document.body.style.overflow = open ? 'hidden' : '';
  });
  const closeSubs = (except) => $$('.nav li.open').forEach((li) => {
    if (li === except) return;
    li.classList.remove('open');
    $('button', li)?.setAttribute('aria-expanded', 'false');
  });
  $$('.nav-row button').forEach((b) => b.addEventListener('click', () => {
    const li = b.closest('li');
    closeSubs(li);
    b.setAttribute('aria-expanded', li.classList.toggle('open'));
  }));
  document.addEventListener('click', (e) => { if (!e.target.closest('.nav')) closeSubs(); });
  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    closeSubs();
    if (nav?.classList.contains('open')) burger.click();
    const wa = $('.wa-list:not([hidden])');
    if (wa) $('.wa>button').click();
  });

  // Tahapan layanan di beranda
  const tabs = $$('.belt-tab');
  const select = (i, focus) => {
    tabs.forEach((t, j) => { t.setAttribute('aria-selected', i === j); t.tabIndex = i === j ? 0 : -1; });
    $$('.hero-photos img').forEach((img, j) => {
      if (i === j && img.dataset.src) { img.src = img.dataset.src; delete img.dataset.src; }
      img.classList.toggle('on', i === j);
    });
    $$('.belt-panel').forEach((p, j) => { p.hidden = i !== j; });
    if (focus) tabs[i].focus();
  };
  tabs.forEach((t, i) => {
    t.addEventListener('click', () => select(i));
    t.addEventListener('keydown', (e) => {
      const step = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
      if (step) { e.preventDefault(); select((i + step + tabs.length) % tabs.length, true); }
    });
  });

  // Filter katalog
  const chips = $$('[data-filter]');
  const filter = (value) => {
    chips.forEach((c) => c.setAttribute('aria-pressed', c.dataset.filter === value));
    let n = 0;
    $$('.unit').forEach((u) => { u.hidden = value !== '' && u.dataset.category !== value; n += !u.hidden; });
    const count = $('#unit-count');
    if (count) count.textContent = n + ' unit';
  };
  chips.forEach((c) => c.addEventListener('click', () => filter(c.dataset.filter)));

  // Foto produk
  $$('.thumbs button').forEach((b) => b.addEventListener('click', () => {
    const main = $('.main-img');
    main.src = b.dataset.src;
    main.alt = b.dataset.alt;
    main.classList.toggle('photo', b.dataset.photo === '1');
    $$('.thumbs button').forEach((x) => x.setAttribute('aria-pressed', x === b));
  }));

  // Galeri
  const box = $('.lightbox');
  $$('.gallery button').forEach((b) => b.addEventListener('click', () => {
    $('img', box).src = b.dataset.full;
    $('img', box).alt = $('p', box).textContent = b.dataset.alt;
    box.showModal();
  }));
  box?.addEventListener('click', (e) => { if (e.target === box) box.close(); });

  // WhatsApp
  const wa = $('.wa>button');
  wa?.addEventListener('click', () => {
    const list = $('.wa-list');
    list.hidden = !list.hidden;
    wa.setAttribute('aria-expanded', !list.hidden);
  });

  // Salin tautan / kode
  $$('[data-copy]').forEach((b) => b.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(b.dataset.copy); b.lastElementChild.textContent = 'Tersalin'; }
    catch { window.prompt('Salin teks ini:', b.dataset.copy); }
  }));

  // Cegah kirim ganda
  $$('form[data-once]').forEach((f) => f.addEventListener('submit', () => {
    const b = $('[type=submit]', f);
    b.disabled = true;
    b.textContent = 'Mengirim...';
  }));
  window.addEventListener('pageshow', (e) => { if (e.persisted) location.reload(); });

  // Bahasa Inggris lewat Google Translate. Skrip Google baru dimuat setelah diminta.
  const cookie = 'googtrans=/id/en';
  const isEn = document.cookie.includes(cookie);
  const lang = $('#lang');
  if (isEn) {
    window.gtInit = () => new google.translate.TranslateElement({ pageLanguage: 'id', includedLanguages: 'en,id', autoDisplay: false }, 'gt');
    const s = document.createElement('script');
    s.src = 'https://translate.google.com/translate_a/element.js?cb=gtInit';
    document.body.append(s);
    if (lang) { lang.textContent = 'ID'; lang.setAttribute('aria-label', 'Kembali ke bahasa Indonesia'); }
  }
  lang?.addEventListener('click', () => {
    const domains = ['', ';domain=' + location.hostname, ';domain=.' + location.hostname.replace(/^www\./, '')];
    domains.forEach((d) => { document.cookie = isEn ? `googtrans=;expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/${d}` : `${cookie};path=/${d}`; });
    location.reload();
  });
})();
