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

  // ---------------------------------------------------------------- Gerak
  const root = document.documentElement;
  const motion = root.classList.contains('motion');
  const clamp = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));

  // Titik kursor untuk tombol dan kartu
  document.addEventListener('pointermove', (e) => {
    const el = e.target.closest?.('.points>li');
    if (!el) return;
    const r = el.getBoundingClientRect();
    el.style.setProperty('--gx', e.clientX - r.left + 'px');
    el.style.setProperty('--gy', e.clientY - r.top + 'px');
  }, { passive: true });
  $$('.btn').forEach((b) => ['pointerenter', 'pointerleave'].forEach((ev) => b.addEventListener(ev, (e) => {
    const r = b.getBoundingClientRect();
    b.style.setProperty('--x', e.clientX - r.left + 'px');
    b.style.setProperty('--y', e.clientY - r.top + 'px');
  })));

  // Panel layanan
  $$('.panels').forEach((box) => {
    const panels = $$('.panel', box);
    const open = (p) => panels.forEach((x) => x.classList.toggle('on', x === p));
    panels.forEach((p) => {
      p.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') open(p); });
      p.addEventListener('focus', () => open(p));
      // Layar sentuh lebar: ketukan pertama membuka panel, ketukan kedua membuka halaman.
      p.addEventListener('pointerdown', (e) => { p.dataset.tap = e.pointerType !== 'mouse' && innerWidth > 900 && !p.classList.contains('on') ? '1' : ''; });
      p.addEventListener('click', (e) => { if (p.dataset.tap) { e.preventDefault(); p.dataset.tap = ''; open(p); } });
    });
  });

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

  // Header mengecil, lalu menyingkir saat menggulir ke bawah
  const head = $('.site-head');
  let lastY = scrollY;
  const header = () => {
    const y = scrollY;
    head?.classList.toggle('stuck', y > 40);
    if (Math.abs(y - lastY) > 6) {
      head?.classList.toggle('away', y > lastY && y > 500 && !nav?.classList.contains('open'));
      lastY = y;
    }
  };

  // Lebar layar tanpa scrollbar, dipakai CSS untuk menyejajarkan foto dengan kolom isi
  const fit = () => root.style.setProperty('--vw', root.clientWidth + 'px');
  fit();
  addEventListener('resize', fit);

  // Hal yang mengikuti gulir
  const scrubs = [];
  if (motion) {
    $$('[data-lines]').forEach((h) => {
      const words = h.textContent.trim().split(/\s+/);
      h.replaceChildren(...words.flatMap((w, i) => {
        const o = document.createElement('span'), n = document.createElement('span');
        o.className = 'w';
        o.style.setProperty('--i', i);
        n.textContent = w;
        o.append(n);
        return [o, ' '];
      }));
    });
    $$('[data-expand]').forEach((el) => scrubs.push(() => {
      const r = el.getBoundingClientRect();
      el.style.setProperty('--p', clamp((innerHeight * .6 - r.top) / (innerHeight * .55)).toFixed(4));
    }));
    $$('[data-fill]').forEach((el) => {
      const words = el.textContent.trim().split(/\s+/).map((w) => { const s = document.createElement('span'); s.textContent = w; return s; });
      el.replaceChildren(...words.flatMap((s) => [s, ' ']));
      scrubs.push(() => {
        const r = el.getBoundingClientRect();
        const p = clamp((innerHeight * .88 - r.top) / (innerHeight * .34 + r.height)) * (words.length + 6);
        words.forEach((s, i) => s.style.setProperty('--o', clamp((p - i) / 6).toFixed(2)));
      });
    });
    $$('[data-route]').forEach((box) => {
      const base = $('.route-base', box), done = $('.route-done', box), truck = $('.truck', box), map = $('.route-map', box), ol = $('ol', box);
      const stops = $$('li', box), len = base.getTotalLength();
      // Panjang lintasan pada tiap titik X, supaya truk masuk dan keluar tepat di tepi layar
      const at = (x) => { let a = 0, b = len; for (let i = 0; i < 24; i++) { const m = (a + b) / 2; if (base.getPointAtLength(m).x < x) a = m; else b = m; } return a; };
      done.style.strokeDasharray = len;
      let from = 0, to = len, width = 0;
      scrubs.push(() => {
        const r = box.getBoundingClientRect();
        if (r.bottom < -200 || r.top > innerHeight + 200) return;
        if (innerWidth <= 860) {
          const o = ol.getBoundingClientRect(), p = clamp((innerHeight * .62 - o.top) / o.height);
          ol.style.setProperty('--p', p);
          truck.style.transform = `translateY(${p * (o.height - 80)}px)`;
          stops.forEach((s) => s.classList.toggle('on', s.offsetTop < p * o.height - 6));
          return;
        }
        const k = map.clientWidth / 1200;
        if (width !== innerWidth) {
          width = innerWidth;
          const side = (innerWidth - map.clientWidth) / 2 / k + 60;
          from = at(-side); to = at(1200 + side);
        }
        const p = clamp((innerHeight * .25 - r.top) / (r.height - innerHeight * .95));
        const l = from + (to - from) * p, pt = base.getPointAtLength(l), n = base.getPointAtLength(Math.min(len, l + 4));
        done.style.strokeDashoffset = len - l;
        truck.style.transform = `translate(${pt.x * k}px,${pt.y * k}px) rotate(${Math.atan2(n.y - pt.y, n.x - pt.x) * 22}deg)`;
        stops.forEach((s) => s.classList.toggle('on', pt.x > s.dataset.x - 30));
      });
    });
    $$('.timeline').forEach((el) => scrubs.push(() => {
      const r = el.getBoundingClientRect();
      el.style.setProperty('--p', clamp((innerHeight * .7 - r.top) / r.height).toFixed(4));
    }));
  } else {
    $$('.route-map li').forEach((s) => s.classList.add('on'));
  }

  let ticking = false;
  const frame = () => { ticking = false; header(); scrubs.forEach((f) => f()); };
  const tick = () => { if (!ticking) { ticking = true; requestAnimationFrame(frame); } };
  addEventListener('scroll', tick, { passive: true });
  addEventListener('resize', tick);
  addEventListener('load', tick);
  frame();

  if (motion && 'IntersectionObserver' in window) {
    // Kartu dan foto muncul bergantian
    const show = new IntersectionObserver((list) => {
      let i = 0;
      list.filter((e) => e.isIntersecting).forEach((e) => {
        e.target.style.setProperty('--d', Math.min(i++, 5) * 80 + 'ms');
        e.target.classList.add('in');
        show.unobserve(e.target);
        setTimeout(() => e.target.classList.remove('rise', 'unveil', 'in'), 2000);
      });
    }, { rootMargin: '0px 0px -8% 0px' });
    const later = (sel, cls) => $$(sel).forEach((el) => {
      if (el.getBoundingClientRect().top < innerHeight) return;
      el.classList.add(cls);
      show.observe(el);
    });
    later('.head:not(.center),.tile,.post,.points>li,.unit,.doc,.steps>li,.timeline>li,.people li,.numbers div,.figures div,.group>div,.fold,.cta-text,.gallery button,.callout,.big-quote', 'rise');
    later('.photo img,.cta-photo img,.about-photo', 'unveil');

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

  // Gradasi hidup (WebGL). Kalau tidak didukung, latar CSS di .mesh yang tampil.
  const VERT = 'attribute vec2 p;void main(){gl_Position=vec4(p,0.,1.);}';
  const FRAG = `precision highp float;uniform vec2 r,m;uniform float t;uniform vec3 a,b,c,d;
void main(){vec2 uv=gl_FragCoord.xy/r,p=uv*vec2(r.x/r.y,1.)*1.15,q=p-m*vec2(r.x/r.y,1.)*1.15;
p+=q*exp(-dot(q,q)*3.)*.55;
for(float i=1.;i<4.;i++){p.x+=.42/i*sin(i*1.7*p.y+t*.5+i*1.4);p.y+=.36/i*cos(i*1.5*p.x+t*.42+i);}
float x=.5+.5*sin(p.x*1.5+p.y),y=.5+.5*cos(p.y*1.9-p.x*.8);
vec3 o=mix(a,b,smoothstep(.15,.9,x));o=mix(o,c,smoothstep(.5,1.,y)*.85);o=mix(o,d,smoothstep(.45,.95,x*(1.-y)));
o+=(fract(sin(dot(gl_FragCoord.xy,vec2(12.9,78.2)))*43758.5)-.5)/160.;gl_FragColor=vec4(o,1.);}`;
  const PALETTE = {
    light: ['#ffffff', '#e4f5da', '#b9e4a6', '#f5e4b4'],
    dark: ['#04301a', '#065c30', '#0c7a3d', '#3f7a2c'],
  };
  const rgb = (h) => [1, 3, 5].map((i) => parseInt(h.slice(i, i + 2), 16) / 255);
  $$('.mesh').forEach((cv) => {
    const gl = cv.getContext('webgl', { antialias: false, alpha: false, powerPreference: 'low-power' });
    if (!gl) return;
    const prog = gl.createProgram();
    [[gl.VERTEX_SHADER, VERT], [gl.FRAGMENT_SHADER, FRAG]].forEach(([type, src]) => {
      const sh = gl.createShader(type);
      gl.shaderSource(sh, src);
      gl.compileShader(sh);
      gl.attachShader(prog, sh);
    });
    gl.linkProgram(prog);
    if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) return;
    gl.useProgram(prog);
    gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
    gl.enableVertexAttribArray(0);
    gl.bindAttribLocation(prog, 0, 'p');
    gl.vertexAttribPointer(gl.getAttribLocation(prog, 'p'), 2, gl.FLOAT, false, 0, 0);
    const u = Object.fromEntries(['r', 'm', 't', 'a', 'b', 'c', 'd'].map((n) => [n, gl.getUniformLocation(prog, n)]));
    PALETTE[cv.dataset.mesh].forEach((h, i) => gl.uniform3fv(u['abcd'[i]], rgb(h)));
    const mouse = [.75, .6], aim = [.75, .6];
    cv.parentElement.addEventListener('pointermove', (e) => {
      const r = cv.getBoundingClientRect();
      aim[0] = (e.clientX - r.left) / r.width;
      aim[1] = 1 - (e.clientY - r.top) / r.height;
    }, { passive: true });
    const draw = (t) => {
      // Resolusi rendah sudah cukup: gradasi halus, beban GPU kecil.
      const w = Math.max(2, Math.round(cv.clientWidth * .4)), h = Math.max(2, Math.round(cv.clientHeight * .4));
      if (cv.width !== w || cv.height !== h) { cv.width = w; cv.height = h; gl.viewport(0, 0, w, h); }
      mouse.forEach((v, i) => { mouse[i] = v + (aim[i] - v) * .05; });
      gl.uniform2f(u.r, w, h);
      gl.uniform2f(u.m, mouse[0], mouse[1]);
      gl.uniform1f(u.t, t / 1000 + 8);
      gl.drawArrays(gl.TRIANGLES, 0, 3);
    };
    if (!motion) { draw(0); addEventListener('resize', () => draw(0)); return; }
    let on = false, last = 0;
    const loop = (t) => { if (!on) return; if (t - last > 30) { last = t; draw(t); } requestAnimationFrame(loop); };
    new IntersectionObserver(([e]) => {
      if (e.isIntersecting && !on) { on = true; requestAnimationFrame(loop); } else if (!e.isIntersecting) on = false;
    }).observe(cv);
    draw(0);
  });
})();
