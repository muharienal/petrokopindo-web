(() => {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const csrf = $('meta[name=csrf-token]')?.content;
  const icons = JSON.parse($('#icon-data')?.textContent || '{}');
  const svg = (name) => icons[name] || icons['circle-check'] || '';
  const el = (tag, props = {}, ...kids) => {
    const n = document.createElement(tag);
    for (const [k, v] of Object.entries(props)) {
      if (k === 'html') n.innerHTML = v; // hanya dipakai untuk ikon SVG bawaan
      else if (k.startsWith('on')) n.addEventListener(k.slice(2), v);
      else if (k in n && k !== 'list') n[k] = v;
      else n.setAttribute(k, v);
    }
    n.append(...kids.filter((x) => x !== null && x !== undefined));
    return n;
  };
  const mediaUrl = (p) => (!p ? '' : /^(https?:)?\//.test(p) ? p : '/media/' + p);
  let uid = 0;

  // Penanda perubahan yang belum disimpan
  const form = $('#edit-form');
  let dirty = false;
  const touch = () => {
    if (!form || dirty) return;
    dirty = true;
    const note = $('.savebar .dirty');
    if (note) note.textContent = 'Ada perubahan yang belum disimpan';
  };
  form?.addEventListener('input', touch);
  form?.addEventListener('change', touch);
  window.addEventListener('beforeunload', (e) => { if (dirty) e.preventDefault(); });

  // Pemilih gambar
  const picker = $('#picker');
  let onPick = null, nextPage = null;
  const load = async (url, append) => {
    const grid = $('.grid', picker);
    if (!append) grid.textContent = 'Memuat...';
    const res = await fetch(url, { headers: { Accept: 'application/json' } });
    if (!res.ok) { grid.textContent = 'Gagal memuat gambar. Muat ulang halaman ini.'; return; }
    const data = await res.json();
    if (!append) grid.textContent = data.items.length ? '' : 'Tidak ada gambar yang cocok.';
    data.items.forEach((m) => grid.append(el('button', { type: 'button', title: m.path, onclick: () => choose(m) }, el('img', { src: m.url, alt: m.alt || '', loading: 'lazy' }), el('span', { textContent: m.alt || m.path }))));
    nextPage = data.next;
    $('footer', picker).hidden = !nextPage;
  };
  const choose = (m) => { picker.close(); onPick?.(m); };
  const pickImage = (fn) => { onPick = fn; $('input[type=search]', picker).value = ''; picker.showModal(); load('/admin/media'); };
  const upload = async (file) => {
    const body = new FormData();
    body.append('file', file);
    const res = await fetch('/admin/media', { method: 'POST', body, headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf } });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(data.message || 'Gambar gagal diunggah. Ukurannya mungkin melebihi batas server.');
    return data;
  };
  if (picker) {
    let timer;
    $('input[type=search]', picker).addEventListener('input', (e) => { clearTimeout(timer); timer = setTimeout(() => load('/admin/media?q=' + encodeURIComponent(e.target.value)), 250); });
    $('footer button', picker).addEventListener('click', () => load(nextPage, true));
    $('input[type=file]', picker).addEventListener('change', async (e) => {
      const file = e.target.files[0];
      if (!file) return;
      const label = $('.up-label', picker);
      label.textContent = 'Mengunggah...';
      try { choose(await upload(file)); } catch (err) { alert(err.message); }
      label.textContent = 'Unggah gambar';
      e.target.value = '';
    });
  }

  // Pemilih ikon
  const iconDlg = $('#icon-picker');
  let onIcon = null;
  if (iconDlg) Object.keys(icons).forEach((n) => $('.grid', iconDlg).append(el('button', { type: 'button', title: n, 'aria-label': n, html: icons[n], onclick: () => { iconDlg.close(); onIcon?.(n); } })));

  const imageInput = (value, set, name) => {
    const box = el('div', { className: 'img-field' });
    const draw = () => {
      box.replaceChildren(
        ...(name ? [el('input', { type: 'hidden', name, value: value || '' })] : []),
        ...(value ? [el('img', { src: mediaUrl(value), alt: '' })] : []),
        el('div', { className: 'row' },
          el('button', { type: 'button', className: 'btn alt sm', textContent: value ? 'Ganti gambar' : 'Pilih gambar', onclick: () => pickImage((m) => { value = m.path; set(value); draw(); touch(); }) }),
          value ? el('button', { type: 'button', className: 'btn alt sm', textContent: 'Lepas', onclick: () => { value = ''; set(''); draw(); touch(); } }) : null));
    };
    draw();
    return box;
  };
  const iconInput = (value, set, name) => {
    const box = el('div', { className: 'icon-field' });
    const draw = () => box.replaceChildren(
      ...(name ? [el('input', { type: 'hidden', name, value: value || '' })] : []),
      el('span', { className: 'now', html: value ? svg(value) : '' }),
      el('button', { type: 'button', className: 'btn alt sm', textContent: 'Pilih ikon', onclick: () => { onIcon = (n) => { value = n; set(n); draw(); touch(); }; iconDlg.showModal(); } }));
    draw();
    return box;
  };

  // Editor teks
  const editor = (area, compact) => {
    if (!window.Jodit) return;
    const buttons = compact ? 'bold,italic,ul,ol,link,|,undo,source' : 'paragraph,bold,italic,|,ul,ol,|,link,pilihGambar,table,hr,|,undo,redo,eraser,|,source,fullsize';
    const j = Jodit.make(area, {
      height: compact ? 170 : 520, minHeight: 120, toolbarAdaptive: false, buttons, showCharsCounter: false, showXPathInStatusbar: false, showWordsCounter: !compact,
      askBeforePasteHTML: false, askBeforePasteFromWord: false, defaultActionOnPaste: 'insert_clear_html', disablePlugins: 'speech-recognize,ai-assistant,add-new-line', hidePoweredByJodit: true,
      controls: {
        paragraph: { list: { p: 'Paragraf', h2: 'Judul', h3: 'Subjudul', blockquote: 'Kutipan' } },
        pilihGambar: { icon: 'image', tooltip: 'Sisipkan gambar', exec: (ed) => { ed.s.save(); pickImage((m) => { ed.s.restore(); ed.s.insertHTML(`<img src="${m.url}" alt="${(m.alt || '').replace(/"/g, '&quot;')}">`); }); } },
      },
    });
    j.events.on('change', () => { area.value = j.value; area.dispatchEvent(new Event('input', { bubbles: true })); });
    return j;
  };

  const input = (f, obj) => {
    const id = 'x' + (++uid);
    const set = (v) => { obj[f.name] = v; };
    const val = obj[f.name];
    let node;
    if (f.type === 'repeater') { obj[f.name] = Array.isArray(val) ? val : []; node = list(obj[f.name], f); }
    else if (f.type === 'image') node = imageInput(val, set);
    else if (f.type === 'icon') node = iconInput(val, set);
    else if (f.type === 'toggle') {
      return el('div', { className: 'fld' }, el('label', { className: 'check' }, el('input', { type: 'checkbox', checked: !!val, onchange: (e) => set(e.target.checked) }), f.label));
    } else if (f.type === 'textarea' || f.type === 'richtext') {
      node = el('textarea', { id, value: val || '', oninput: (e) => set(e.target.value) });
      if (f.type === 'richtext') node.dataset.lazyEditor = '1';
    } else node = el('input', { id, type: 'text', value: val ?? '', oninput: (e) => set(e.target.value) });
    return el('div', { className: 'fld' }, el('label', { htmlFor: id, textContent: f.label }), node, f.help ? el('p', { className: 'help', textContent: f.help }) : null);
  };
  const plain = (h) => new DOMParser().parseFromString(String(h || ''), 'text/html').body.textContent.trim();
  const nameOf = (o) => plain(o.heading || o.title || o.name || o.q || o.label || o.text || o.day || o.c1 || o.alt || o.body || o.value || '').slice(0, 90) || 'Tanpa judul';

  // Daftar berulang: dipakai untuk kartu, FAQ, dan bagian halaman
  const list = (data, f) => {
    const root = el('div'), items = el('div', { className: 'items' });
    const isSections = f.type === 'sections';
    const draw = (openIndex) => {
      items.replaceChildren(...data.map((o, i) => {
        const def = isSections ? f.children[o.type] : { fields: f.children };
        if (!def) return el('div');
        const name = el('span', { className: 'name', textContent: nameOf(o) });
        const inside = el('div', { className: 'inside' });
        const card = el('div', { className: 'item' });
        const open = (state) => {
          card.classList.toggle('open', state);
          toggle.setAttribute('aria-expanded', state);
          if (state && !inside.childElementCount) {
            inside.append(...def.fields.map((x) => input(x, o)));
            $$('textarea[data-lazy-editor]', inside).forEach((t) => { if (t.closest('.inside') === inside) { delete t.dataset.lazyEditor; editor(t, true); } });
          }
        };
        const toggle = el('button', { type: 'button', className: 'toggle', 'aria-expanded': 'false', onclick: () => open(!card.classList.contains('open')) }, el('span', { html: svg('chevron-right') }), name, isSections ? el('span', { className: 'kind', textContent: def.label }) : null);
        const move = (d) => { [data[i], data[i + d]] = [data[i + d], data[i]]; draw(); touch(); };
        inside.addEventListener('input', () => { name.textContent = nameOf(o); });
        card.append(el('header', {}, toggle,
          el('button', { type: 'button', className: 'ibtn', 'aria-label': 'Naikkan', disabled: i === 0, html: svg('arrow-up'), onclick: () => move(-1) }),
          el('button', { type: 'button', className: 'ibtn', 'aria-label': 'Turunkan', disabled: i === data.length - 1, html: svg('arrow-down'), onclick: () => move(1) }),
          el('button', { type: 'button', className: 'ibtn', 'aria-label': 'Gandakan', html: svg('copy'), onclick: () => { data.splice(i + 1, 0, structuredClone(o)); draw(i + 1); touch(); } }),
          el('button', { type: 'button', className: 'ibtn', 'aria-label': 'Hapus', html: svg('trash-2'), onclick: () => { if (confirm(`Hapus “${nameOf(o)}”?`)) { data.splice(i, 1); draw(); touch(); } } })), inside);
        if (i === openIndex) queueMicrotask(() => { open(true); });
        return card;
      }));
    };
    const push = (o) => { data.push(o); draw(data.length - 1); touch(); };
    const add = el('div', { className: 'add' });
    if (isSections) {
      const kinds = el('div', { className: 'kinds', hidden: true }, ...Object.entries(f.children).map(([type, d]) => el('button', { type: 'button', className: 'btn alt sm', textContent: d.label, onclick: () => { kinds.hidden = true; push({ type }); } })));
      add.append(el('button', { type: 'button', className: 'btn alt', textContent: 'Tambah bagian', onclick: () => { kinds.hidden = !kinds.hidden; } }));
      root.append(items, add, kinds);
    } else {
      add.append(el('button', { type: 'button', className: 'btn alt sm', textContent: 'Tambah', onclick: () => push({}) }));
      root.append(items, add);
    }
    draw();
    return root;
  };

  // Pasang pada formulir
  $$('[data-json]').forEach((host) => {
    const hidden = $('input[type=hidden]', host);
    let data;
    try { data = JSON.parse(hidden.value || '[]'); } catch { data = []; }
    if (!Array.isArray(data)) data = [];
    host.append(list(data, JSON.parse(host.dataset.json)));
    hidden.form.addEventListener('submit', () => { hidden.value = JSON.stringify(data); });
  });
  $$('[data-image]').forEach((h) => h.append(imageInput(h.dataset.value, () => {}, h.dataset.image)));
  $$('[data-icon]').forEach((h) => h.append(iconInput(h.dataset.value, () => {}, h.dataset.icon)));
  $$('textarea[data-editor]').forEach((t) => editor(t, false));
  form?.addEventListener('submit', () => { dirty = false; });

  // Alamat dari judul
  const slug = $('[data-slug]');
  if (slug && !slug.value) {
    const source = $('[name=title],[name=name]');
    let manual = false;
    slug.addEventListener('input', () => { manual = true; });
    source?.addEventListener('input', () => { if (!manual) slug.value = source.value.toLowerCase().normalize('NFKD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '').slice(0, 120); });
  }

  $$('form[data-confirm]').forEach((f) => f.addEventListener('submit', (e) => { if (!confirm(f.dataset.confirm)) e.preventDefault(); else dirty = false; }));
  $$('dialog [data-close]').forEach((b) => b.addEventListener('click', () => b.closest('dialog').close()));
  $('.menu-btn')?.addEventListener('click', (e) => { e.stopPropagation(); $('.side').classList.toggle('open'); });
  document.addEventListener('click', (e) => { if (!e.target.closest('.side')) $('.side')?.classList.remove('open'); });
  $('#quick-upload')?.addEventListener('change', (e) => e.target.form.submit());
})();
