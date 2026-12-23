(() => {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];

  // Menu
  const nav = $('#nav'), burger = $('.burger');
  burger?.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    burger.setAttribute('aria-expanded', open);
    $('.site-head').classList.toggle('menu', open);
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

  // Gambar di menu berganti mengikuti pilihan
  $$('[data-preview]').forEach((a) => ['mouseenter', 'focus'].forEach((ev) => a.addEventListener(ev, () => {
    const box = $('.preview', a.closest('.sub')), last = box?.lastElementChild;
    if (!box || last.getAttribute('src') === a.dataset.preview) return;
    const img = new Image();
    img.alt = '';
    img.src = a.dataset.preview;
    box.append(img);
    if (box.children.length > 3) box.firstElementChild.remove();
  })));

  // Perubahan kecil di halaman dibuat mengalir. Browser lama langsung menampilkan hasilnya.
  const flow = (fn) => {
    if (!document.startViewTransition || !document.documentElement.classList.contains('motion')) return fn();
    const mark = document.documentElement.classList;
    mark.add('flowing');
    const t = document.startViewTransition(fn);
    t.finished.catch(() => {}).then(() => mark.remove('flowing'));
    [t.ready, t.finished].forEach((x) => x.catch(() => {}));
  };

  // Formulir yang ditolak: langsung antar ke pesan kesalahannya
  const fault = $('.bad');
  if (fault) { fault.tabIndex = -1; requestAnimationFrame(() => { fault.scrollIntoView({ block: 'center', behavior: 'instant' }); fault.focus({ preventScroll: true }); }); }

  // Filter katalog
  const chips = $$('[data-filter]');
  const filter = (value) => {
    chips.forEach((c) => c.setAttribute('aria-pressed', c.dataset.filter === value));
    let n = 0;
    $$('.unit').forEach((u) => { u.hidden = value !== '' && u.dataset.category !== value; n += !u.hidden; });
    const count = $('#unit-count');
    if (count) count.textContent = n + ' unit';
  };
  if (chips.length) $$('.units .unit').forEach((u, i) => { u.style.viewTransitionName = 'unit-' + i; });
  chips.forEach((c) => c.addEventListener('click', () => flow(() => filter(c.dataset.filter))));

  // Foto produk
  $$('.thumbs button').forEach((b) => b.addEventListener('click', () => {
    const next = new Image();
    next.src = b.dataset.src;
    // Tunggu foto siap dulu, supaya tidak sempat kosong
    next.decode().catch(() => {}).then(() => flow(() => {
      const main = $('.main-img');
      main.src = b.dataset.src;
      main.alt = b.dataset.alt;
      main.classList.toggle('photo', b.dataset.photo === '1');
      $$('.thumbs button').forEach((x) => x.setAttribute('aria-pressed', x === b));
    }));
  }));

  // Foto kartu yang diklik berubah menjadi foto utama halaman berikutnya
  $$('.unit a[href*="/persewaan-alat-berat/"],.post a').forEach((a) => a.addEventListener('click', () => {
    const img = $('img', a.closest('.unit,.post'));
    if (!img) return;
    $$('.main-img').forEach((m) => { m.style.viewTransitionName = 'none'; });
    img.style.viewTransitionName = 'utama';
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
    b.dataset.text = b.textContent;
    b.disabled = true;
    b.textContent = 'Mengirim...';
  }));
  window.addEventListener('pageshow', (e) => {
    if (!e.persisted) return;
    // Kembali lewat tombol Back: pulihkan tombol kirim tanpa memuat ulang halaman
    $$('form[data-once] [type=submit][data-text]').forEach((b) => { b.disabled = false; b.textContent = b.dataset.text; });
    $$('.unit img,.post img').forEach((i) => { i.style.viewTransitionName = ''; });
    $$('.main-img').forEach((m) => { m.style.viewTransitionName = ''; });
  });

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

  // ---------------------------------------------------------------- Gerak
  const root = document.documentElement;
  const motion = root.classList.contains('motion');
  const clamp = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));

  // Judul dipecah per kata, tiap kata naik dari balik garis
  const split = (el, wrap) => {
    const words = el.textContent.trim().split(/\s+/);
    el.replaceChildren(...words.flatMap((w, i) => {
      const o = document.createElement('span');
      o.style.setProperty('--i', i);
      if (wrap) { const n = document.createElement('span'); n.textContent = w; o.className = 'w'; o.append(n); } else o.textContent = w;
      return [o, ' '];
    }));
  };
  if (motion) $$('[data-words]').forEach((el) => split(el, true));

  // Pembuka beranda: enam usaha bergantian. Garis emas di bawah nama usaha sekaligus menjadi penghitung waktunya.
  $$('[data-hero]').forEach((box) => {
    const slides = $$('.slide', box), texts = $$('.hero-text>div', box), rail = $('.rail', box), tabs = $$('.rail>button:not(.hold-btn)', box);
    const hold = $('.hold-btn', box), tick = $('.tick', box);
    let now = 0, ask = 0;
    const load = (n) => {
      const img = $('img', slides[n]);
      if (img?.dataset.src) {
        if (img.dataset.set) img.srcset = img.dataset.set;
        img.src = img.dataset.src;
        delete img.dataset.src;
      }
      return img ? img.decode().catch(() => {}) : Promise.resolve();
    };
    const go = async (n) => {
      if (n === now && ask === 0) return;
      const id = ++ask;
      await load(n);
      if (id !== ask) return;
      ask = 0;
      if (n === now) return;
      slides.forEach((s, i) => { s.classList.toggle('was', i === now); s.classList.toggle('on', i === n); s.classList.toggle('in', i === n); });
      texts.forEach((t, i) => t.classList.toggle('on', i === n));
      box.style.setProperty('--wait', '.35s');
      tabs.forEach((t, i) => { if (i === n - 1) t.setAttribute('aria-current', 'true'); else t.removeAttribute('aria-current'); });
      tick.hidden = n !== 0;
      now = n;
      const tab = tabs[n - 1];
      if (tab && rail.scrollWidth > rail.clientWidth) rail.scrollTo({ left: tab.offsetLeft - rail.firstElementChild.offsetLeft, behavior: 'smooth' });
      load((n + 1) % slides.length);
    };
    const next = () => go((now + 1) % slides.length);
    box.addEventListener('animationend', (e) => { if (e.animationName === 'isi') next(); });
    let over;
    tabs.forEach((t, i) => {
      t.addEventListener('click', () => go(i + 1));
      t.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') { clearTimeout(over); over = setTimeout(() => go(i + 1), 140); } });
      t.addEventListener('pointerleave', () => clearTimeout(over));
    });
    let stop = false, inside = false, seen = true;
    const sync = () => box.classList.toggle('hold', stop || inside || !seen);
    hold.addEventListener('click', () => { stop = !stop; hold.setAttribute('aria-pressed', stop); hold.setAttribute('aria-label', stop ? 'Jalankan pergantian foto' : 'Hentikan pergantian foto'); sync(); });
    rail.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') { inside = true; sync(); } });
    rail.addEventListener('pointerleave', () => { inside = false; sync(); });
    box.addEventListener('focusin', (e) => { if (e.target.matches(':focus-visible')) { inside = true; sync(); } });
    box.addEventListener('focusout', () => { inside = false; sync(); });
    new IntersectionObserver(([e]) => { seen = e.isIntersecting; sync(); }).observe(box);
    // Geser dengan jari
    let x0 = null;
    const main = $('.hero-text', box);
    main.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; }, { passive: true });
    main.addEventListener('touchend', (e) => {
      const dx = e.changedTouches[0].clientX - x0;
      if (Math.abs(dx) > 60) go((now + (dx < 0 ? 1 : slides.length - 1)) % slides.length);
    }, { passive: true });
    const ready = () => setTimeout(() => load(1), 800);
    if (document.readyState === 'complete') ready(); else addEventListener('load', ready);
  });

  // Solusi industri: panel yang disorot terbuka, panel sesudahnya bergeser
  $$('[data-panels]').forEach((box) => {
    const items = $$('.panel', box);
    const open = (n) => items.forEach((p, i) => {
      p.classList.toggle('on', i === n);
      p.classList.toggle('next', i > n);
      $('button', p).setAttribute('aria-expanded', i === n);
    });
    items.forEach((p, i) => {
      const b = $('button', p);
      let wait;
      b.addEventListener('click', () => open(i));
      b.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') wait = setTimeout(() => open(i), 90); });
      b.addEventListener('pointerleave', () => clearTimeout(wait));
    });
    const size = () => box.style.setProperty('--cpx', Math.min(box.clientWidth * .094, 118) + 'px');
    size();
    new ResizeObserver(size).observe(box);
  });

  // Penunjuk "Lihat" di atas foto
  if (motion && matchMedia('(hover:hover) and (pointer:fine)').matches && $('[data-peek]')) {
    const dot = document.createElement('div'), label = document.createElement('b');
    dot.className = 'peek';
    dot.setAttribute('aria-hidden', 'true');
    dot.append(label);
    document.body.append(dot);
    let x = 0, y = 0, cx = 0, cy = 0, run = false, on = null;
    const move = () => {
      cx += (x - cx) * .2; cy += (y - cy) * .2;
      dot.style.transform = `translate3d(${cx.toFixed(1)}px,${cy.toFixed(1)}px,0)`;
      if (on || Math.abs(x - cx) > .5) requestAnimationFrame(move); else run = false;
    };
    const spot = (el) => {
      if (el === on) return;
      if (el && !on) { cx = x; cy = y; }
      on = el;
      if (el) label.textContent = el.dataset.peek || 'Lihat';
      dot.classList.toggle('on', !!el);
      if (el && !run) { run = true; requestAnimationFrame(move); }
    };
    document.addEventListener('pointermove', (e) => {
      x = e.clientX; y = e.clientY;
      const el = e.target.closest?.('[data-peek]');
      spot(el && e.target.closest('img,.tile,button') ? el : null);
    }, { passive: true });
    document.addEventListener('scroll', () => spot(null), { passive: true });
    document.documentElement.addEventListener('pointerleave', () => spot(null));
  }

  // Pemilih forklift: unit terkecil yang beban amannya mencukupi
  $$('[data-picker]').forEach((box) => {
    const range = $('input', box), out = $('[data-load]', box), picks = $$('.pick', box);
    const update = () => {
      const v = +range.value;
      out.textContent = v.toFixed(1).replace('.', ',');
      range.style.setProperty('--v', (v - range.min) / (range.max - range.min) * 100 + '%');
      range.setAttribute('aria-valuetext', out.textContent + ' ton');
      const pick = picks.find((p) => +p.dataset.max >= v) || picks[picks.length - 1];
      picks.forEach((p) => { p.hidden = p !== pick; });
    };
    range.addEventListener('input', update);
    update();
  });

  $$('[data-pause]').forEach((b) => b.addEventListener('click', () => {
    const paused = b.closest('section').classList.toggle('paused');
    b.setAttribute('aria-pressed', paused);
    b.textContent = paused ? 'Jalankan' : 'Jeda';
  }));

  // Header mengecil, lalu menyingkir saat menggulir ke bawah. Kelas hanya diubah saat keadaannya berganti.
  const head = $('.site-head');
  let lastY = scrollY, stuck = null, away = null;
  const header = (y) => {
    const on = stuck ? y > 8 : y > 28;
    if (stuck !== on) head?.classList.toggle('stuck', stuck = on);
    if (Math.abs(y - lastY) < 10) return;
    const hide = y > lastY && y > 220 && !nav?.classList.contains('open') && !$('.nav li.open');
    if (away !== hide) head?.classList.toggle('away', away = hide);
    lastY = y;
  };

  // Ukuran dibaca sekali saat tata letak berubah. Saat menggulir, tidak ada yang diukur, hanya transform yang ditulis.
  const layouts = [], scrubs = [];
  layouts.push(() => {
    const vw = root.clientWidth;
    root.style.setProperty('--vw', vw + 'px');
  });

  if (motion) {
    $$('[data-fill]').forEach((el) => split(el, false));

    $$('[data-route]').forEach((box) => {
      const path = $('.route-base', box), truck = $('.truck', box), map = $('.route-map', box), clip = $('.route-clip', box), inner = clip.firstElementChild, ol = $('ol', box);
      const stops = $$('li', box), lit = stops.map(() => null);
      // Tabel ketinggian rute per 10 satuan X, dihitung sekali
      const X0 = -500, STEP = 10, table = [], len = path.getTotalLength();
      for (let l = 0, x = X0; x <= 1700; x += STEP) {
        let pt = path.getPointAtLength(l);
        while (pt.x < x && l < len) pt = path.getPointAtLength(l += 5);
        table.push(pt.y);
      }
      const yAt = (x) => { const f = clamp((x - X0) / STEP, 0, table.length - 1.001), i = Math.floor(f); return table[i] + (table[i + 1] - table[i]) * (f - i); };
      let cur = null, drawn = false, top = 0, span = 1, k = 1, side = 0, narrow = false, olTop = 0, olH = 1, tops = [];
      layouts.push(() => {
        narrow = innerWidth <= 860;
        const y = scrollY;
        if (narrow) {
          const r = ol.getBoundingClientRect();
          olTop = r.top + y; olH = r.height; tops = stops.map((s) => s.offsetTop);
        } else {
          const r = box.getBoundingClientRect();
          top = r.top + y; span = r.height - innerHeight; k = map.clientWidth / 1200;
          side = Math.ceil((root.clientWidth - map.clientWidth) / 2);
          map.style.setProperty('--side', side + 'px');
          drawn = false;
        }
      });
      const light = (i, on) => { if (lit[i] !== on) stops[i].classList.toggle('on', lit[i] = on); };
      scrubs.push((y) => {
        const goal = narrow ? clamp((y + innerHeight * .62 - olTop) / olH) : clamp((y - top + innerHeight * .25) / (span + innerHeight * .2));
        if (cur === null) cur = goal;
        if (Math.abs(goal - cur) < .0004) { if (cur === goal && drawn) return false; cur = goal; } else cur += (goal - cur) * .16;
        drawn = true;
        if (narrow) {
          map.style.setProperty('--p', cur.toFixed(4));
          truck.style.transform = `translate3d(0,${(cur * (olH - 80)).toFixed(1)}px,0)`;
          stops.forEach((_, i) => light(i, tops[i] < cur * olH - 6));
        } else {
          const w = 1200 * k, px = -side - 40 + (w + 2 * side + 80) * cur, x = px / k;
          const yy = yAt(x), dy = yAt(x + 12) - yy, off = Math.min(0, px - (w + side));
          clip.style.transform = `translate3d(${off.toFixed(1)}px,0,0)`;
          inner.style.transform = `translate3d(${(-off).toFixed(1)}px,0,0)`;
          truck.style.transform = `translate3d(${px.toFixed(1)}px,${(yy * k).toFixed(1)}px,0) rotate(${(dy * 1.4).toFixed(1)}deg)`;
          stops.forEach((s, i) => light(i, x > s.dataset.x - 30));
        }
        return cur !== goal;
      });
    });
  } else {
    $$('.route-map li').forEach((s) => s.classList.add('on'));
  }

  let ticking = false;
  const frame = () => {
    const y = scrollY;
    header(y);
    let more = false;
    scrubs.forEach((f) => { more = f(y) || more; });
    if (more) requestAnimationFrame(frame); else ticking = false;
  };
  const tick = () => { if (!ticking) { ticking = true; requestAnimationFrame(frame); } };
  const measure = () => { layouts.forEach((f) => f()); tick(); };
  measure();
  addEventListener('scroll', tick, { passive: true });
  let wait;
  new ResizeObserver(() => { clearTimeout(wait); wait = setTimeout(measure, 120); }).observe(document.body);

  // Daftar isi untuk halaman panjang, bagian yang sedang dibaca ikut disorot
  const aside = $('.body-grid .aside'), parts = $$('.body-grid .flow>section').filter((x) => $('h2', x));
  if (aside && parts.length > 3) {
    const box = document.createElement('nav'), ul = document.createElement('ul'), h = document.createElement('h2');
    box.className = 'toc';
    box.setAttribute('aria-label', 'Isi halaman');
    h.textContent = 'Di halaman ini';
    const links = parts.map((x, i) => {
      x.id ||= 'bagian-' + (i + 1);
      const li = document.createElement('li'), a = document.createElement('a');
      a.href = '#' + x.id;
      a.textContent = $('h2', x).textContent;
      li.append(a);
      ul.append(li);
      return a;
    });
    box.append(h, ul);
    aside.append(box);
    const seen = new IntersectionObserver((list) => list.forEach((e) => {
      if (!e.isIntersecting) return;
      const n = parts.indexOf(e.target);
      links.forEach((a, i) => { a.classList.toggle('on', i === n); if (i === n) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current'); });
    }), { rootMargin: '-20% 0px -70% 0px' });
    parts.forEach((x) => seen.observe(x));
  }

  // Logo klien hanya berjalan saat bagiannya terlihat
  const live = new IntersectionObserver((list) => list.forEach((e) => e.target.classList.toggle('live', e.isIntersecting)));
  $$('.clients').forEach((el) => live.observe(el));

  if (motion && 'IntersectionObserver' in window) {
    // Kartu dan foto muncul bergantian
    const show = new IntersectionObserver((list) => {
      let i = 0;
      list.filter((e) => e.isIntersecting).forEach((e) => {
        e.target.style.setProperty('--d', Math.min(i++, 5) * 80 + 'ms');
        e.target.classList.add('in');
        show.unobserve(e.target);
        if (!e.target.matches('[data-fill]')) setTimeout(() => e.target.classList.remove('rise', 'curtain', 'in'), 2000);
      });
    }, { rootMargin: '0px 0px -8% 0px' });
    const later = (sel, cls) => $$(sel).forEach((el) => {
      if (el.getBoundingClientRect().top < innerHeight) return;
      if (cls === 'curtain' && el.closest('.air,.news')) el.style.setProperty('--cover', '#f3f6f2');
      el.classList.add(cls);
      show.observe(el);
    });
    later('.head:not(.center),.points>li,.unit,.doc,.steps>li,.timeline>li,.people li,.numbers div,.figures div,.group>div,.cta-text,.go-cards li,.callout,.post>a>div,.panels', 'rise');
    later('.photo,.about-photo,.tile,.gallery button,.big-quote', 'curtain');
    $$('[data-fill]').forEach((el) => show.observe(el));

    // Angka menghitung naik; teks aslinya selalu dikembalikan di akhir
    const count = new IntersectionObserver((list) => list.forEach((e) => {
      if (!e.isIntersecting) return;
      count.unobserve(e.target);
      const el = e.target, text = el.textContent, m = text.match(/^\D*(\d[\d.]*)/);
      if (!m) return;
      const dots = m[1].includes('.'), end = +m[1].replace(/\./g, ''), start = !dots && end > 1900 && end < 2100 ? end - 60 : 0, t0 = performance.now();
      const step = (t) => {
        const p = clamp((t - t0) / 1500), v = Math.round(start + (end - start) * (1 - (1 - p) ** 4));
        el.textContent = p < 1 ? text.replace(m[1], dots ? v.toLocaleString('id-ID') : v) : text;
        if (p < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    }), { threshold: .5 });
    $$('[data-count],.numbers dd').forEach((el) => count.observe(el));
  }
})();
