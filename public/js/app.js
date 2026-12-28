(() => {
/* ==================== FOTO ILUSTRASI (SVG) ==================== */
let uid = 0;
const SKIN = ['#f1c27d','#e0ac69','#c68642','#a86b3c','#f5d0a9'];
const CLOTH = ['#1d4ed8','#1e3a8a','#facc15','#0a0a0a','#f8fafc','#475569','#0e7490','#b45309'];
const HIJAB = ['#1e3a8a','#facc15','#f1f5f9','#0a0a0a','#64748b','#9d174d','#1d4ed8'];
const rng = seed => { let s = (seed * 2654435761) >>> 0 || 7; return () => { s ^= s << 13; s >>>= 0; s ^= s >>> 17; s ^= s << 5; s >>>= 0; return s / 4294967296; }; };
const pick = (a, r) => a[Math.floor(r() * a.length)];
const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

function person(x, y, sc, r) {
  const sk = pick(SKIN, r), cl = pick(CLOTH, r);
  const head = r() < .45
    ? `<path d="M-17 -60Q-19 -92 0 -92Q19 -92 17 -60Q10 -50 0 -50Q-10 -50 -17 -60Z" fill="${pick(HIJAB, r)}"/><ellipse cy="-71" rx="9.5" ry="11.5" fill="${sk}"/>`
    : `<circle cy="-72" r="13" fill="${sk}"/><path d="M-13.5 -73Q-14 -88 0 -88Q14 -88 13.5 -73Q8 -80 0 -80Q-8 -80 -13.5 -73Z" fill="#1f1b18"/>`;
  const stroke = cl === '#f8fafc' ? ' stroke="#cbd5e1" stroke-width="1"' : '';
  return `<g transform="translate(${x.toFixed(1)} ${y}) scale(${sc})"><rect x="-5" y="-62" width="10" height="16" fill="${sk}"/><path d="M-27 0Q-27 -46 0 -50Q27 -46 27 0Z" fill="${cl}"${stroke}/>${head}</g>`;
}
function row(y, sc, gap, r, start = -10) {
  let s = '';
  for (let x = start + r() * gap * .5; x < 420; x += gap * (.8 + r() * .4)) s += person(x, y, sc, r);
  return s;
}
function textBars(x, y, w, col, r, n = 2) {
  let s = '';
  for (let i = 0; i < n; i++) s += `<rect x="${x}" y="${y + i * 14}" width="${(w * (.55 + r() * .45)).toFixed(0)}" height="7" rx="3" fill="${col}"/>`;
  return s;
}

function photo(seed, kind, label) {
  const r = rng(seed + 11), id = 'p' + (++uid);
  const wall = pick([['#e0e7ff','#f8fafc'],['#fef3c7','#fffbeb'],['#dbeafe','#eff6ff'],['#e2e8f0','#f8fafc']], r);
  let body = '';
  if (kind === 'crowd') {
    body = `<rect width="400" height="300" fill="url(#${id}w)"/>
      <rect x="70" y="26" width="260" height="70" rx="4" fill="#1e3a8a"/><rect x="70" y="26" width="10" height="70" fill="#facc15"/>
      ${textBars(96, 42, 200, '#ffffff', r)}<rect x="96" y="76" width="90" height="6" rx="3" fill="#facc15"/>
      <rect y="190" width="400" height="110" fill="#cbd5e1"/>
      ${row(205, .55, 34, r)}${row(250, .78, 52, r)}${row(318, 1.1, 82, r, 10)}`;
  } else if (kind === 'class') {
    body = `<rect width="400" height="300" fill="url(#${id}w)"/>
      <rect x="28" y="40" width="190" height="112" rx="4" fill="#ffffff" stroke="#94a3b8" stroke-width="3"/>
      ${textBars(46, 60, 150, '#1d4ed8', r, 3)}<rect x="46" y="112" width="80" height="6" rx="3" fill="#facc15"/>
      <rect y="210" width="400" height="90" fill="#d6d3d1"/>
      <rect x="250" y="170" width="110" height="10" rx="2" fill="#78350f"/><rect x="258" y="180" width="8" height="40" fill="#78350f"/><rect x="344" y="180" width="8" height="40" fill="#78350f"/>
      ${person(300, 172, .9, r)}
      ${row(330, 1.25, 96, r, 20)}`;
  } else if (kind === 'outdoor') {
    body = `<rect width="400" height="300" fill="url(#${id}s)"/>
      <circle cx="${(60 + r() * 280).toFixed(0)}" cy="58" r="26" fill="#facc15" opacity=".9"/>
      ${[0,1,2,3,4,5,6].map(i => { const h = 50 + r() * 70, w = 40 + r() * 30; return `<rect x="${(i * 62 - 10).toFixed(0)}" y="${(200 - h).toFixed(0)}" width="${w.toFixed(0)}" height="${h.toFixed(0)}" fill="#1e3a8a" opacity="${(.25 + r() * .25).toFixed(2)}"/>`; }).join('')}
      <rect y="200" width="400" height="100" fill="#94a3b8"/><rect y="236" width="400" height="4" fill="#e2e8f0" opacity=".7"/>
      <line x1="110" y1="140" x2="110" y2="250" stroke="#334155" stroke-width="4"/><line x1="290" y1="140" x2="290" y2="250" stroke="#334155" stroke-width="4"/>
      <rect x="110" y="140" width="180" height="46" fill="#ffffff"/><rect x="110" y="140" width="180" height="8" fill="#facc15"/>
      ${textBars(128, 158, 140, '#1d4ed8', r)}
      ${row(262, .8, 50, r)}${row(326, 1.15, 86, r, 0)}`;
  } else if (kind === 'portrait') {
    const bg = pick(['#dbeafe','#fef9c3','#e2e8f0','#e0e7ff'], r);
    body = `<rect width="400" height="300" fill="${bg}"/><circle cx="200" cy="120" r="120" fill="#ffffff" opacity=".55"/>${person(200, 330, 3.1, r)}`;
  } else {
    body = `<rect width="400" height="300" fill="url(#${id}w)"/>`;
  }
  const aria = label ? `role="img" aria-label="Foto ilustrasi: ${esc(label)}"` : 'aria-hidden="true"';
  return `<svg class="pimg" viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice" ${aria}>
    <defs>
      <linearGradient id="${id}w" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="${wall[0]}"/><stop offset="1" stop-color="${wall[1]}"/></linearGradient>
      <linearGradient id="${id}s" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#60a5fa"/><stop offset="1" stop-color="#dbeafe"/></linearGradient>
      <radialGradient id="${id}v" cx=".5" cy=".45" r=".75"><stop offset=".6" stop-color="#000" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".28"/></radialGradient>
    </defs>${body}<rect width="400" height="300" fill="url(#${id}v)"/></svg>`;
}

const BOOKC = [['#1d4ed8','#ffffff'],['#facc15','#0a0a0a'],['#0a0a0a','#facc15'],['#1e3a8a','#ffffff'],['#ffffff','#0a0a0a']];
function coverArt(seed) {
  const r = rng(seed + 3), c = BOOKC[seed % BOOKC.length], ink = c[1];
  let s = '';
  for (let i = 0; i < 4; i++) s += `<circle cx="${(r() * 300).toFixed(0)}" cy="${(80 + r() * 260).toFixed(0)}" r="${(30 + r() * 90).toFixed(0)}" fill="${ink}" opacity="${(.06 + r() * .1).toFixed(2)}"/>`;
  for (let i = 0; i < 3; i++) s += `<rect x="0" y="${(250 + i * 18).toFixed(0)}" width="300" height="6" fill="${ink}" opacity=".18"/>`;
  return `<svg class="pimg" viewBox="0 0 300 400" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="300" height="400" fill="${c[0]}"/>${s}</svg>`;
}

/* Isi semua slot foto yang dirender Blade: <span data-foto="crowd" data-seed="101" data-label="..."> */
function hydrate(root = document) {
  root.querySelectorAll('[data-foto]').forEach(el => {
    el.outerHTML = photo(Number(el.dataset.seed) || 0, el.dataset.foto, el.dataset.label || '');
  });
  root.querySelectorAll('[data-cover]').forEach(el => {
    const seed = Number(el.dataset.cover) || 0, c = BOOKC[seed % BOOKC.length];
    const spine = el.parentElement;
    spine.style.color = c[1];
    if (c[0] === '#ffffff') spine.style.boxShadow = 'inset 0 0 0 1px #d4d4d8';
    el.outerHTML = coverArt(seed);
  });
}

/* ==================== HELPERS ==================== */
const $ = s => document.querySelector(s);
const $$ = s => [...document.querySelectorAll(s)];
const reduce = matchMedia('(prefers-reduced-motion: reduce)');

// Di halaman admin notifikasi memakai SweetAlert2 (berkas lokal di public/vendor); di situs publik memakai toast bawaan.
const pakaiSwal = () => !!window.Swal && document.body.classList.contains('admin');
function toast(msg, jenis = 'success') {
  if (pakaiSwal()) {
    Swal.fire({
      // titleText, bukan title: pesan bisa memuat nama dari isian publik, jadi harus tampil sebagai teks, bukan HTML.
      toast: true, position: 'top-end', icon: jenis, titleText: msg,
      showConfirmButton: false, timer: 3200, timerProgressBar: true,
      customClass: { popup: 'swal-pmii-toast' },
      didOpen: el => { el.addEventListener('mouseenter', Swal.stopTimer); el.addEventListener('mouseleave', Swal.resumeTimer); },
    });
    return;
  }
  const t = $('#toast'); if (!t) return;
  t.textContent = msg; t.classList.add('show');
  clearTimeout(t._t); t._t = setTimeout(() => t.classList.remove('show'), 2600);
}

/* ==================== MENU ==================== */
const burger = $('#burger'), menu = $('#menu');
burger?.addEventListener('click', () => {
  const open = menu.classList.toggle('open');
  burger.setAttribute('aria-expanded', open);
});

/* Menu samping panel admin di layar kecil: tombol, klik di luar, dan Escape menutupnya. */
const admBtn = $('#adm-burger'), admSide = $('#adm-side'), admShade = $('#adm-shade');
function admMenu(open) {
  if (!admBtn) return;
  admSide.classList.toggle('open', open);
  admShade.hidden = !open;
  admBtn.setAttribute('aria-expanded', open);
  admBtn.setAttribute('aria-label', open ? 'Tutup menu admin' : 'Buka menu admin');
  if (open) admSide.querySelector('a')?.focus(); else if (document.activeElement && admSide.contains(document.activeElement)) admBtn.focus();
}
admBtn?.addEventListener('click', () => admMenu(!admSide.classList.contains('open')));
admShade?.addEventListener('click', () => admMenu(false));
document.addEventListener('keydown', e => { if (e.key === 'Escape' && admSide?.classList.contains('open')) admMenu(false); });

document.addEventListener('click', e => {
  const t = e.target.closest('[data-toast]');
  if (t) toast(t.dataset.toast);
  const s = e.target.closest('[data-scroll]');
  if (s) {
    const el = document.getElementById(s.dataset.scroll);
    el?.scrollIntoView({ behavior: reduce.matches ? 'auto' : 'smooth', block: 'start' });
  }
});

/* Select filter langsung mengirim form */
$$('[data-autosubmit]').forEach(el => el.addEventListener('change', () => el.form.requestSubmit()));

/* ==================== SLIDER HERO (kubus 3D) ==================== */
// Tanpa tombol kontrol (keputusan pemilik). Pergantian berhenti saat kursor atau fokus ada di hero,
// saat tab tidak terlihat, dan sama sekali tidak berjalan bila pengunjung memilih kurangi gerak.
const heroSlider = $('[data-hero-slider]');
if (heroSlider) {
  const stage = heroSlider.querySelector('.hero-stage');
  const faces = [...stage.querySelectorAll('.hero-face')];
  let idx = 0, timer = null, busy = false, hover = false;

  const setHalf = () => stage.style.setProperty('--half', stage.offsetWidth / 2 + 'px');
  const next = () => {
    if (busy) return;
    const from = faces[idx];
    idx = (idx + 1) % faces.length;
    const to = faces[idx];
    busy = true;
    to.classList.add('is-on', 'in-next');
    from.classList.add('out-next');
    to.addEventListener('animationend', () => {
      from.classList.remove('is-on', 'out-next');
      to.classList.remove('in-next');
      busy = false;
    }, { once: true });
  };
  const schedule = () => {
    clearInterval(timer);
    if (!reduce.matches && !hover && !document.hidden) timer = setInterval(next, 6000);
  };

  setHalf();
  addEventListener('resize', setHalf);
  heroSlider.addEventListener('mouseenter', () => { hover = true; schedule(); });
  heroSlider.addEventListener('mouseleave', () => { hover = false; schedule(); });
  heroSlider.addEventListener('focusin', () => { hover = true; schedule(); });
  heroSlider.addEventListener('focusout', e => { if (!heroSlider.contains(e.relatedTarget)) { hover = false; schedule(); } });
  document.addEventListener('visibilitychange', schedule);
  reduce.addEventListener?.('change', schedule);
  // Muat foto berikutnya setelah halaman selesai, supaya pergantian pertama tidak kosong.
  addEventListener('load', () => faces.forEach(f => { const img = f.querySelector('img'); if (img) img.loading = 'eager'; }));
  schedule();
}

/* ==================== TAB PROFIL ==================== */
const tabBtns = $$('.tabbtn');
tabBtns.forEach((b, i) => b.addEventListener('click', () => {
  tabBtns.forEach((x, k) => { x.classList.toggle('on', k === i); x.setAttribute('aria-selected', k === i); });
  $$('[data-tabpanel]').forEach((p, k) => { p.hidden = k !== i; });
}));

/* ==================== MODAL ==================== */
const modal = $('#modal');
let tiles = [], modalIdx = -1, lastFocus = null;
function openModal(html, cls = '') {
  if (!modal) return;
  if (!modal.classList.contains('show')) lastFocus = document.activeElement;
  modal.innerHTML = `<div class="modal-box ${cls}">${html}<button class="modal-close" aria-label="Tutup">×</button></div>`;
  modal.classList.add('show'); document.body.classList.add('lock');
  modal.querySelector('.modal-close').focus();
}
function closeModal() {
  modal.classList.remove('show'); document.body.classList.remove('lock'); modalIdx = -1; orangIdx = -1;
  modal.setAttribute('aria-label', 'Pratinjau foto');
  lastFocus?.focus?.();
}

/* Galeri: foto unggahan (data-src) atau ilustrasi */
function openGaleri(list, i) {
  tiles = list; modalIdx = i;
  const t = tiles[i];
  const big = t.dataset.src
    ? `<img class="pimg modal-latar" src="${esc(t.dataset.src)}" alt="" aria-hidden="true"><img class="pimg" src="${esc(t.dataset.src)}" alt="${esc(t.dataset.cap)}">`
    : photo(Number(t.dataset.seed), t.dataset.kind, t.dataset.cap);
  openModal(`
    <div class="modal-big">${big}</div>
    <div class="modal-bar">
      <p>${esc(t.dataset.cap)}<small>${esc(t.dataset.kat)} · ${i + 1} dari ${tiles.length}</small></p>
      <div class="modal-nav">
        <button data-step="-1" aria-label="Foto sebelumnya">‹</button>
        <button data-step="1" aria-label="Foto berikutnya">›</button>
      </div>
    </div>`);
}
const stepGaleri = d => { if (modalIdx >= 0) openGaleri(tiles, (modalIdx + d + tiles.length) % tiles.length); };

/* Profil pengurus: klik kartu/nama di halaman Struktur Pengurus. Panah kiri-kanan pindah ke pengurus lain. */
let orang = [], orangIdx = -1;
function openProfil(i) {
  orangIdx = i;
  const d = orang[i].dataset;
  const foto = d.gambar
    ? `<img src="${esc(d.gambar)}" alt="Foto ${esc(d.nama)}">`
    : `<span class="profil-inisial" aria-hidden="true">${esc(d.inisial)}</span>`;
  openModal(`
    <div class="profil-foto">${foto}</div>
    <div class="profil-info">
      <p class="profil-grup">${esc(d.grup)}</p>
      <h3>${esc(d.nama)}</h3>
      <p class="profil-jab">${esc(d.jabatan)}</p>
      ${d.ig ? `<span class="profil-ig">${esc(d.ig)}</span>` : ''}
      <div class="profil-bawah">
        <span>${i + 1} dari ${orang.length} pengurus</span>
        <div class="modal-nav">
          <button data-step="-1" aria-label="Pengurus sebelumnya">‹</button>
          <button data-step="1" aria-label="Pengurus berikutnya">›</button>
        </div>
      </div>
    </div>`, 'profil');
  modal.setAttribute('aria-label', `Profil ${d.nama}`);
}
const stepProfil = d => { if (orangIdx >= 0) openProfil((orangIdx + d + orang.length) % orang.length); };
orang = $$('[data-profil]');
orang.forEach((b, i) => b.addEventListener('click', () => openProfil(i)));

$$('.gallery').forEach(g => {
  const list = [...g.querySelectorAll('.tile')];
  list.forEach((t, i) => t.addEventListener('click', () => openGaleri(list, i)));
});

/* Dialog teks dari <template>, misalnya detail jenjang kaderisasi */
$$('[data-dialog]').forEach(b => b.addEventListener('click', () => {
  const tpl = document.getElementById(b.dataset.dialog);
  if (!tpl) return;
  openModal(tpl.innerHTML, 'small');
  modal.setAttribute('aria-label', tpl.content.querySelector('h3, h2')?.textContent.trim() || b.textContent.trim());
}));

modal?.addEventListener('click', e => {
  if (e.target === modal || e.target.closest('.modal-close')) return closeModal();
  const s = e.target.closest('[data-step]');
  if (s) orangIdx >= 0 ? stepProfil(Number(s.dataset.step)) : stepGaleri(Number(s.dataset.step));
});
window.addEventListener('keydown', e => {
  if (!modal?.classList.contains('show')) return;
  if (e.key === 'Escape') closeModal();
  if (modalIdx >= 0 && e.key === 'ArrowLeft') stepGaleri(-1);
  if (modalIdx >= 0 && e.key === 'ArrowRight') stepGaleri(1);
  if (orangIdx >= 0 && e.key === 'ArrowLeft') stepProfil(-1);
  if (orangIdx >= 0 && e.key === 'ArrowRight') stepProfil(1);
});

/* ==================== SALIN TAUTAN & KONFIRMASI HAPUS ==================== */
document.addEventListener('click', async e => {
  const c = e.target.closest('[data-copy]');
  if (!c) return;
  const pesan = c.dataset.copyPesan || 'Tautan disalin';
  try { await navigator.clipboard.writeText(c.dataset.copy); toast(pesan); return; } catch {}
  // Cadangan untuk browser yang menolak Clipboard API: salin lewat kotak teks sementara.
  const t = Object.assign(document.createElement('textarea'), { value: c.dataset.copy, readOnly: true });
  t.style.cssText = 'position:fixed;left:-9999px;top:0';
  document.body.append(t);
  t.select();
  const ok = document.execCommand('copy');
  t.remove();
  c.focus();
  toast(ok ? pesan : 'Tidak bisa menyalin otomatis. Pilih teksnya lalu salin manual.');
});
// Konfirmasi sebelum menghapus atau mengembalikan isian. Admin memakai dialog SweetAlert2;
// tanpa SweetAlert2 jatuh ke confirm() bawaan browser.
async function tanya({ judul, teks, ok = 'Ya, hapus', bahaya = true }) {
  if (!pakaiSwal()) return confirm(teks);
  const hasil = await Swal.fire({
    titleText: judul, text: teks, icon: bahaya ? 'warning' : 'question',
    showCancelButton: true, confirmButtonText: ok, cancelButtonText: 'Batal',
    reverseButtons: true, focusCancel: true, buttonsStyling: false,
    customClass: { popup: 'swal-pmii', actions: 'swal-pmii-aksi', confirmButton: 'btn ' + (bahaya ? 'btn-merah' : 'btn-blue'), cancelButton: 'btn btn-ghost' },
  });
  return hasil.isConfirmed;
}
// Kirim sekali saja: tombol dikunci supaya klik ganda tidak mengirim perintah hapus dua kali.
function kirimSekali(f) {
  if (f._kirim) return;
  f._kirim = true;
  [...f.querySelectorAll('[type=submit]'), ...(f.id ? $$(`[type=submit][form="${f.id}"]`) : [])].forEach(b => { b.disabled = true; b.dataset.terkunci = ''; });
  HTMLFormElement.prototype.submit.call(f);
}
// Kembali lewat tombol "back" browser: buka lagi kunci tombolnya.
addEventListener('pageshow', () => {
  $$('form').forEach(f => { f._kirim = false; });
  $$('[data-terkunci]').forEach(b => { b.disabled = false; delete b.dataset.terkunci; });
});
$$('form[data-confirm]').forEach(f => f.addEventListener('submit', async e => {
  e.preventDefault();
  if (f._kirim) return;
  const ok = await tanya({ judul: f.dataset.confirmJudul || 'Yakin?', teks: f.dataset.confirm, ok: f.dataset.confirmOk || 'Ya, hapus', bahaya: !f.dataset.confirmOk });
  if (ok) kirimSekali(f);
}));

/* ==================== PILIH BANYAK DI DAFTAR ADMIN ==================== */
// Centang beberapa baris lalu hapus sekaligus. Shift+klik memilih satu rentang baris.
const formBanyak = $('form[data-hapus-banyak]');
if (formBanyak) {
  const kotak = $$('input[data-pilih]'), semua = $('input[data-pilih-semua]');
  const bar = $('#pilihbar'), jumlah = bar.querySelector('[data-jumlah-pilih]');
  const satuan = formBanyak.dataset.satuan;
  let terakhir = null;
  const terpilih = () => kotak.filter(k => k.checked);
  const segarkan = () => {
    const n = terpilih().length;
    kotak.forEach(k => k.closest('tr').classList.toggle('terpilih', k.checked));
    jumlah.textContent = n;
    bar.hidden = n === 0;
    document.body.classList.toggle('ada-pilihan', n > 0);
    if (semua) { semua.checked = n > 0 && n === kotak.length; semua.indeterminate = n > 0 && n < kotak.length; }
  };
  kotak.forEach(k => k.addEventListener('click', e => {
    if (e.shiftKey && terakhir && terakhir !== k) {
      const [a, b] = [kotak.indexOf(terakhir), kotak.indexOf(k)].sort((x, y) => x - y);
      kotak.slice(a, b + 1).forEach(x => { x.checked = k.checked; });
    }
    terakhir = k;
    segarkan();
  }));
  semua?.addEventListener('change', () => { kotak.forEach(k => { k.checked = semua.checked; }); segarkan(); });
  bar.querySelector('[data-batal-pilih]').addEventListener('click', () => {
    kotak.forEach(k => { k.checked = false; });
    segarkan();
    (semua || kotak[0])?.focus();
  });
  formBanyak.addEventListener('submit', async e => {
    e.preventDefault();
    const n = terpilih().length;
    if (!n || formBanyak._kirim) return;
    const ok = await tanya({
      judul: `Hapus ${n} ${satuan}?`,
      teks: `${n} ${satuan} yang dipilih akan dihapus permanen, termasuk fotonya. Tindakan ini tidak bisa dibatalkan.`,
      ok: `Ya, hapus ${n} ${satuan}`,
    });
    if (ok) kirimSekali(formBanyak);
  });
  // Setujui terpilih (khusus kader dari formulir publik): kirim id yang dicentang lewat form PATCH tersendiri.
  const formSetujui = $('form[data-setujui-banyak]');
  bar.querySelector('[data-setujui-terpilih]')?.addEventListener('click', async () => {
    const dipilih = terpilih();
    if (!dipilih.length || !formSetujui || formSetujui._kirim) return;
    const ok = await tanya({
      judul: `Setujui ${dipilih.length} ${satuan}?`,
      teks: `Data yang masih menunggu verifikasi akan tampil di halaman Data Kader. Data yang sudah aktif tidak berubah.`,
      ok: 'Ya, setujui', bahaya: false,
    });
    if (!ok) return;
    formSetujui.querySelectorAll('input[name="ids[]"]').forEach(i => i.remove());
    dipilih.forEach(k => formSetujui.append(Object.assign(document.createElement('input'), { type: 'hidden', name: 'ids[]', value: k.value })));
    kirimSekali(formSetujui);
  });
  // Browser bisa memulihkan centang saat halaman dibuka ulang lewat tombol kembali.
  addEventListener('pageshow', segarkan);
  segarkan();
}

/* ==================== ALAMAT BERTINGKAT (FORMULIR KADER) ==================== */
// Provinsi > Kabupaten/Kota > Kecamatan > Kelurahan/Desa. Daftar diambil dari server situs sendiri
// (tabel wilayah lokal) dan disimpan di memori, jadi memilih ulang wilayah yang sama tidak memuat lagi.
$$('[data-wilayah]').forEach(kotak => {
  const url = kotak.dataset.url;
  const pilihan = [...kotak.querySelectorAll('select[data-tingkat]')];
  const galat = kotak.querySelector('.wilayah-galat');
  const simpanan = new Map();
  const isi = (sel, daftar, teksKosong) => {
    sel.replaceChildren(new Option(teksKosong, ''), ...daftar.map(w => new Option(w.nama, w.kode)));
  };
  const kosongkanSetelah = i => pilihan.slice(i + 1).forEach((sel, j) => {
    const sebelumnya = pilihan[i + j];
    isi(sel, [], 'Pilih ' + sebelumnya.labels[0].firstChild.textContent.trim().toLowerCase() + ' dulu');
    sel.disabled = true;
  });
  const muat = async kode => {
    if (!simpanan.has(kode)) {
      const res = await fetch(url + '/' + encodeURIComponent(kode), { headers: { Accept: 'application/json' } });
      if (!res.ok) throw new Error(res.status);
      simpanan.set(kode, await res.json());
    }
    return simpanan.get(kode);
  };
  pilihan.forEach((sel, i) => sel.addEventListener('change', async () => {
    galat.hidden = true;
    sel.removeAttribute('aria-invalid');
    kosongkanSetelah(i);
    const berikut = pilihan[i + 1];
    if (!berikut || !sel.value) return;
    isi(berikut, [], 'Memuat...');
    berikut.setAttribute('aria-busy', 'true');
    const kode = sel.value;
    try {
      const daftar = await muat(kode);
      if (sel.value !== kode) return; // pilihan sudah diganti lagi sebelum daftar ini tiba
      isi(berikut, daftar, berikut.dataset.kosong);
      berikut.disabled = false;
    } catch {
      isi(berikut, [], 'Gagal memuat');
      galat.textContent = 'Daftar wilayah gagal dimuat. Periksa koneksi, lalu pilih ulang ' + sel.labels[0].firstChild.textContent.trim().toLowerCase() + '.';
      galat.hidden = false;
    } finally {
      berikut.removeAttribute('aria-busy');
    }
  }));
});

/* ==================== DROPDOWN BERTINGKAT DARI DATABASE (RAYON MENGIKUTI KOMISARIAT) ==================== */
// select[data-ikut="id-induk"] berisi pilihan sesuai nilai induknya; peta diambil dari data-peta (JSON).
// Induk belum dipilih: dikunci. Induk tanpa anak (komisariat tanpa rayon): dikunci dan tidak wajib, jadi tetap bisa lanjut.
$$('select[data-ikut]').forEach(sel => {
  const induk = document.getElementById(sel.dataset.ikut);
  if (!induk) return;
  let peta = {};
  try { peta = JSON.parse(sel.dataset.peta || '{}'); } catch { return; }
  const bintang = sel.labels?.[0]?.querySelector('.req');
  const placeholder = sel.options[0]?.textContent || '';
  const terapkan = () => {
    const nilai = sel.value;
    // data-bebas (saringan admin): tanpa induk, semua anak boleh dipilih.
    const daftar = induk.value ? (peta[induk.value] || []) : (sel.dataset.bebas ? [...new Set(Object.values(peta).flat())] : null);
    let teks = placeholder;
    if (!daftar) teks = sel.dataset.teksInduk || placeholder;
    else if (!daftar.length) teks = sel.dataset.teksKosong || placeholder;
    if (sel.dataset.bebas) teks = placeholder;
    sel.replaceChildren(new Option(teks, ''), ...(daftar || []).map(n => new Option(n, n)));
    if (daftar && daftar.includes(nilai)) sel.value = nilai;
    const kunci = !sel.dataset.bebas && (!daftar || !daftar.length);
    sel.dataset.kunci = kunci ? '1' : '';
    sel.disabled = kunci || !!sel.closest('[hidden]');
    sel.required = !kunci && sel.dataset.wajib === '1';
    if (bintang) bintang.hidden = kunci;
  };
  induk.addEventListener('change', terapkan);
  terapkan();
});

/* ==================== FORMULIR KADER: STATUS, JENJANG, TAHUN ==================== */
// Status "Alumni" menyembunyikan isian khusus kader aktif (komisariat, rayon, jenjang, media sosial, Tentang Anda).
// Isian yang tersembunyi juga dinonaktifkan, jadi tidak ikut terkirim dan tidak menghalangi kirim.
const formKader = $('[data-isi-kader]');
if (formKader) {
  const status = formKader.querySelector('[data-keanggotaan]');
  const khusus = [...formKader.querySelectorAll('[data-khusus-kader]')];
  const jenisPilih = [...formKader.querySelectorAll('[data-jenis-pilih]')];
  const panel = jenis => formKader.querySelector(`[data-jenis-panel="${jenis}"]`);
  const daftarInformal = formKader.querySelector('[data-informal-daftar]');
  const tambahInformal = formKader.querySelector('[data-informal-tambah]');
  const MAKS_INFORMAL = 10;

  // Pesan wajib untuk isian kelompok yang tidak bisa memakai atribut required biasa.
  const periksaJenjang = () => {
    const alumni = status?.value === 'alumni';
    const [formal, informal] = jenisPilih;
    formal.setCustomValidity(!alumni && !formal.checked && !informal.checked ? 'Pilih formal, informal, atau keduanya.' : '');
    const centang = [...panel('formal').querySelectorAll('input[type=checkbox]')];
    centang[0]?.setCustomValidity(!alumni && formal.checked && !centang.some(c => c.checked) ? 'Centang minimal satu jenjang formal.' : '');
    const isian = [...daftarInformal.querySelectorAll('input')];
    isian[0]?.setCustomValidity(!alumni && informal.checked && !isian.some(i => i.value.trim()) ? 'Tulis minimal satu kaderisasi informal.' : '');
  };

  const segarkan = () => {
    const alumni = status?.value === 'alumni';
    formKader.classList.toggle('mode-alumni', alumni);
    khusus.forEach(el => { el.hidden = alumni; });
    jenisPilih.forEach(c => { panel(c.dataset.jenisPilih).hidden = !c.checked; });
    // Kontrol di dalam bagian yang tersembunyi dinonaktifkan; yang tampil diaktifkan lagi.
    formKader.querySelectorAll('[data-khusus-kader] :is(input,select,button), [data-jenis-panel] :is(input,button)').forEach(c => {
      c.disabled = !!c.closest('[hidden]') || c.dataset.kunci === '1';
    });
    if (tambahInformal) tambahInformal.hidden = daftarInformal.children.length >= MAKS_INFORMAL;
    periksaJenjang();
  };

  const nomori = () => [...daftarInformal.children].forEach((li, i) => {
    li.querySelector('input').setAttribute('aria-label', 'Kaderisasi informal ' + (i + 1));
    li.querySelector('[data-informal-hapus]').setAttribute('aria-label', 'Hapus kaderisasi informal ' + (i + 1));
  });

  tambahInformal?.addEventListener('click', () => {
    if (daftarInformal.children.length >= MAKS_INFORMAL) return;
    const baru = daftarInformal.firstElementChild.cloneNode(true);
    const isian = baru.querySelector('input');
    isian.value = '';
    isian.removeAttribute('aria-invalid');
    daftarInformal.append(baru);
    nomori();
    segarkan();
    isian.focus();
  });

  daftarInformal?.addEventListener('click', e => {
    const hapus = e.target.closest('[data-informal-hapus]');
    if (!hapus) return;
    const li = hapus.closest('li');
    if (daftarInformal.children.length === 1) {
      // Baris terakhir tidak dihapus, cukup dikosongkan.
      const isian = li.querySelector('input');
      isian.value = '';
      isian.focus();
    } else {
      const fokus = li.previousElementSibling || li.nextElementSibling;
      li.remove();
      nomori();
      fokus.querySelector('input').focus();
    }
    segarkan();
  });

  formKader.addEventListener('change', segarkan);
  formKader.addEventListener('input', e => { if (e.target.closest('[data-informal-daftar]')) periksaJenjang(); });
  addEventListener('pageshow', segarkan);
  segarkan();
}

// Kalender tahun: tombol membuka kisi 12 tahun yang bisa digeser per 12 tahun. Tahun juga bisa diketik.
// Papan ketik: panah memindah tahun, Enter/Spasi memilih, Escape menutup.
$$('[data-tahun-pilih]').forEach(kotak => {
  const input = kotak.querySelector('input');
  const buka = kotak.querySelector('[data-tahun-buka]');
  const kal = kotak.querySelector('.tahun-kalender');
  const grid = kal.querySelector('[data-tahun-grid]');
  const rentang = kal.querySelector('[data-tahun-rentang]');
  const [mundur, maju] = kal.querySelectorAll('[data-tahun-geser]');
  const min = +kotak.dataset.min, max = +kotak.dataset.max, KOLOM = 4, PER = 12;
  const tahunIni = new Date().getFullYear();
  // Halaman disusun dari tahun terbaru: halaman pertama berakhir di tahun maksimum.
  const awalUntuk = th => max - (PER - 1) - Math.floor((max - th) / PER) * PER;
  let awal = awalUntuk(max);

  const dipilih = () => { const v = +input.value; return v >= min && v <= max ? v : null; };
  const gambar = fokusTahun => {
    const pilih = dipilih();
    grid.replaceChildren(...Array.from({ length: PER }, (_, i) => {
      const th = awal + i;
      const b = document.createElement('button');
      b.type = 'button';
      b.textContent = th;
      b.dataset.tahun = th;
      b.disabled = th < min || th > max;
      b.tabIndex = th === fokusTahun ? 0 : -1;
      b.setAttribute('aria-pressed', th === pilih ? 'true' : 'false');
      if (th === tahunIni) b.classList.add('tahun-ini');
      return b;
    }));
    rentang.textContent = `${Math.max(awal, min)}–${Math.min(awal + PER - 1, max)}`;
    mundur.disabled = awal <= min;
    maju.disabled = awal + PER - 1 >= max;
  };
  const fokuskan = th => {
    th = Math.min(max, Math.max(min, th));
    if (th < awal || th > awal + PER - 1) awal = awalUntuk(th);
    gambar(th);
    grid.querySelector(`[data-tahun="${th}"]`)?.focus();
  };
  const tutup = (kembalikan = true) => {
    if (kal.hidden) return;
    kal.hidden = true;
    buka.setAttribute('aria-expanded', 'false');
    if (kembalikan) buka.focus();
  };
  const bukaKalender = () => {
    const th = dipilih() ?? Math.min(max, tahunIni);
    awal = awalUntuk(th);
    kal.hidden = false;
    buka.setAttribute('aria-expanded', 'true');
    fokuskan(th);
  };
  const pilihTahun = th => {
    input.value = th;
    input.removeAttribute('aria-invalid');
    input.dispatchEvent(new Event('change', { bubbles: true }));
    tutup(false);
    input.focus();
  };

  buka.addEventListener('click', () => (kal.hidden ? bukaKalender() : tutup()));
  input.addEventListener('click', () => { if (kal.hidden) bukaKalender(); });
  input.addEventListener('keydown', e => { if (e.key === 'ArrowDown' && e.altKey) { e.preventDefault(); bukaKalender(); } });
  mundur.addEventListener('click', () => { awal -= PER; gambar(awal + PER - 1); });
  maju.addEventListener('click', () => { awal += PER; gambar(Math.min(awal, max)); });
  grid.addEventListener('click', e => { const b = e.target.closest('button[data-tahun]'); if (b && !b.disabled) pilihTahun(+b.dataset.tahun); });
  grid.addEventListener('keydown', e => {
    const b = e.target.closest('button[data-tahun]');
    if (!b) return;
    const geser = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -KOLOM, ArrowDown: KOLOM, PageUp: -PER, PageDown: PER }[e.key];
    if (geser) { e.preventDefault(); fokuskan(+b.dataset.tahun + geser); }
    else if (e.key === 'Home') { e.preventDefault(); fokuskan(awal); }
    else if (e.key === 'End') { e.preventDefault(); fokuskan(awal + PER - 1); }
  });
  kal.addEventListener('keydown', e => { if (e.key === 'Escape') { e.preventDefault(); tutup(); } });
  // Klik atau fokus di luar kotak menutup kalender.
  document.addEventListener('pointerdown', e => { if (!kotak.contains(e.target)) tutup(false); });
  kotak.addEventListener('focusout', e => { if (e.relatedTarget && !kotak.contains(e.relatedTarget)) tutup(false); });
});

/* Formulir kader: arahkan fokus ke ringkasan galat atau pesan terima kasih supaya langsung terbaca. */
$('#ringkasan-galat, #selesai')?.focus();

/* ==================== HITUNG ANGKA JARINGAN KADER ==================== */
// Angka sudah tertulis di HTML (tetap benar tanpa JavaScript). Saat bagian ini pertama terlihat,
// angka dihitung naik dari 0 untuk menarik mata ke data. Dilewati bila kurangi gerak.
const jaringan = $('.jaringan');
if (jaringan) {
  const tampil = () => {
    if (reduce.matches) return;
    jaringan.querySelectorAll('[data-hitung]').forEach(el => {
      const target = +el.dataset.hitung, mulai = performance.now(), lama = 1200;
      const jalan = t => {
        const p = Math.min(1, (t - mulai) / lama);
        el.textContent = Math.round(target * (1 - (1 - p) ** 3));
        if (p < 1) requestAnimationFrame(jalan);
      };
      requestAnimationFrame(jalan);
      // Cadangan bila browser menahan animasi (tab di latar belakang): angka akhir tetap benar.
      setTimeout(() => { el.textContent = target; }, lama + 150);
    });
  };
  if ('IntersectionObserver' in window) {
    const io2 = new IntersectionObserver(([en]) => { if (en.isIntersecting) { tampil(); io2.disconnect(); } }, { threshold: .35 });
    io2.observe(jaringan);
  } else tampil();
}

/* ==================== ANIMASI SAAT DIGULIR ==================== */
if ('IntersectionObserver' in window && !reduce.matches && !document.body.classList.contains('admin')) {
  const io = new IntersectionObserver(entries => entries.forEach(en => {
    if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
  }), { rootMargin: '0px 0px -8% 0px' });
  $$('.head, .head-row, .card, .step, .event, .tile, .book, .article, .kstat, .profile-grid, .cta-inner').forEach((el, i) => {
    el.classList.add('reveal');
    el.style.animationDelay = (i % 4) * 70 + 'ms';
    io.observe(el);
  });
}

/* ==================== KOMPRES FOTO SEBELUM UNGGAH ====================
   Foto dikecilkan ke sisi terpanjang data-sisi (Full HD / 2560 px), diputar sesuai EXIF, lalu disimpan ulang
   sebagai WebP kualitas tinggi. Kualitas diturunkan bertahap hanya bila hasil masih di atas target.
   Server tetap mengompres ulang (KompresGambar.php), jadi ini terutama supaya foto HP 5 sampai 10 MB lolos batas 2 MB. */
const BATAS_UNGGAH = 2 * 1024 * 1024;
const ukuran = b => b >= 1048576 ? (b / 1048576).toFixed(1).replace('.', ',') + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB';
const keBlob = (canvas, tipe, q) => new Promise(res => canvas.toBlob(res, tipe, q));

async function kompresFoto(file, sisi) {
  let bmp;
  try { bmp = await createImageBitmap(file, { imageOrientation: 'from-image' }); }
  catch { bmp = await createImageBitmap(file); }
  const skala = Math.min(1, sisi / Math.max(bmp.width, bmp.height));
  const w = Math.round(bmp.width * skala), h = Math.round(bmp.height * skala);
  const canvas = document.createElement('canvas');
  canvas.width = w; canvas.height = h;
  const ctx = canvas.getContext('2d');
  ctx.imageSmoothingEnabled = true;
  ctx.imageSmoothingQuality = 'high';
  ctx.drawImage(bmp, 0, 0, w, h);
  bmp.close?.();

  const target = Math.round(600 * 1024 * Math.max(1, (sisi / 1920) ** 2));
  let tipe = 'image/webp', q = 0.86, blob = await keBlob(canvas, tipe, q);
  if (!blob || blob.type !== 'image/webp') { tipe = 'image/jpeg'; blob = await keBlob(canvas, tipe, q); }
  while (blob && blob.size > target && q > 0.7) { q -= 0.04; blob = await keBlob(canvas, tipe, q); }
  if (!blob) throw new Error('gagal');
  const nama = file.name.replace(/\.[^.]+$/, '') + (tipe === 'image/webp' ? '.webp' : '.jpg');
  return { file: new File([blob], nama, { type: tipe, lastModified: Date.now() }), w, h };
}

/* Pratinjau foto terpilih. Input biasa: satu foto (pilihan baru menggantikan). Input multiple (galeri):
   foto menumpuk setiap kali memilih, tiap foto bisa dibuang, dan input.files selalu disamakan dengan daftar. */
const pratinjauUntuk = input => document.getElementById('pratinjau-' + input.name.replace('[]', ''));

function tampilkanPratinjau(input) {
  const ul = pratinjauUntuk(input);
  const daftar = input._foto || [];
  if (!ul) return;
  ul.replaceChildren();
  ul.hidden = !daftar.length;
  daftar.forEach(f => {
    const li = document.createElement('li');
    li.className = 'f-pratinjau-item';
    const teks = `<span class="f-pratinjau-teks"><span class="f-pratinjau-nama">${esc(f.file.name)}</span><span class="f-pratinjau-ukuran">${ukuran(f.file.size)}</span></span>`;
    if (input.dataset.fokus) {
      // Bingkai seukuran kartu galeri; foto di dalamnya digeser untuk memilih bagian yang tampil.
      f.fokus ??= '50% 50%';
      const nama = input.multiple ? input.dataset.fokus + '[]' : input.dataset.fokus;
      li.innerHTML = `<div class="f-fokus" data-fokus-geser tabindex="0" role="group" style="--rasio: ${esc(input.dataset.fokusRasio || '1 / 1')}"
          aria-label="${esc(f.file.name)}. Geser foto, atau tekan tombol panah, untuk memilih bagian yang tampil di galeri.">
          <img src="${f.url}" alt="" draggable="false" style="object-position: ${esc(f.fokus)}">
          <input type="hidden" name="${esc(nama)}" value="${esc(f.fokus)}">
        </div>${teks}`;
      li.querySelector('.f-fokus')._padaUbah = v => { f.fokus = v; };
    } else {
      li.innerHTML = `<img src="${f.url}" alt="" width="160" height="120">${teks}`;
    }
    const buang = document.createElement('button');
    buang.type = 'button';
    buang.className = 'f-pratinjau-buang';
    buang.setAttribute('aria-label', `Buang ${f.file.name} dari daftar`);
    buang.innerHTML = '<span aria-hidden="true">×</span>';
    buang.addEventListener('click', () => {
      URL.revokeObjectURL(f.url);
      input._foto = daftar.filter(x => x !== f);
      samakanInput(input);
      (pratinjauUntuk(input).querySelector('.f-pratinjau-buang') || input).focus();
    });
    li.append(buang);
    ul.append(li);
  });
}

function samakanInput(input, catatan) {
  const daftar = input._foto || [];
  const dt = new DataTransfer();
  daftar.forEach(f => dt.items.add(f.file));
  input.files = dt.files;
  tampilkanPratinjau(input);
  // Foto lama di halaman Ubah disembunyikan selama ada foto pengganti yang dipilih.
  if (!input.multiple) { const lama = input.closest('.f-row')?.querySelector('.f-preview'); if (lama) lama.hidden = daftar.length > 0; }
  // Isian yang tidak perlu selama ada foto baru (misalnya ilustrasi cadangan) disembunyikan.
  $$(`[data-sembunyi-bila="${input.id}"]`).forEach(el => { el.hidden = daftar.length > 0; });
  const info = document.getElementById(input.getAttribute('aria-describedby'));
  const tombol = input.form?.querySelector('[type=submit]');
  if (input.multiple && tombol) {
    tombol.dataset.teksAsli ??= tombol.textContent;
    tombol.textContent = daftar.length > 1 ? `Simpan ${daftar.length} ${input.dataset.satuan || 'foto'}` : tombol.dataset.teksAsli;
  }
  if (!info) return;
  if (input.multiple) {
    const total = daftar.reduce((n, f) => n + f.file.size, 0);
    const ringkas = daftar.length ? `${daftar.length} foto siap disimpan, total ${ukuran(total)}.` : 'Belum ada foto dipilih.';
    info.hidden = false;
    info.textContent = [ringkas, catatan].filter(Boolean).join(' ');
    info.classList.toggle('is-salah', !!catatan && !daftar.length);
  } else if (catatan) {
    info.hidden = false;
    info.textContent = catatan;
  }
}

document.addEventListener('change', async e => {
  const input = e.target.closest('input[type=file][data-kompres]');
  if (!input || input.dataset.sibuk) return;
  const dipilih = [...input.files];
  // Dialog pilih file dibatalkan: browser mengosongkan input, kembalikan daftar yang sudah ada.
  if (!dipilih.length) { if (input._foto?.length) samakanInput(input); return; }

  const info = document.getElementById(input.getAttribute('aria-describedby'));
  const tulis = (teks, salah) => { if (!info) return; info.hidden = false; info.textContent = teks; info.classList.toggle('is-salah', !!salah); };
  const tombol = input.form?.querySelector('[type=submit]');
  const banyak = input.multiple;
  const maksJumlah = banyak ? Number(input.dataset.maksJumlah) || 20 : 1;
  const maksTotal = Number(input.dataset.maksTotal) || Infinity;

  if (!banyak) { (input._foto || []).forEach(f => URL.revokeObjectURL(f.url)); input._foto = []; }
  const daftar = input._foto || (input._foto = []);
  const kunci = f => `${f.name}|${f.size}|${f.lastModified}`;
  const catatan = [];
  let ditolakFormat = 0, kembar = 0, kebesaran = 0, kelebihan = 0, melewatiTotal = 0;

  input.dataset.sibuk = '1';
  if (tombol) tombol.disabled = true;
  try {
    for (const [i, asli] of dipilih.entries()) {
      if (!/^image\/(jpeg|png|webp)$/.test(asli.type)) { ditolakFormat++; continue; }
      if (daftar.some(f => f.kunci === kunci(asli))) { kembar++; continue; }
      if (daftar.length >= maksJumlah) { kelebihan++; continue; }
      tulis(dipilih.length > 1 ? `Mengompres foto ${i + 1} dari ${dipilih.length}…` : 'Mengompres foto…');
      let pakai = asli, w = 0, h = 0;
      try {
        const hasil = await kompresFoto(asli, Number(input.dataset.sisi) || 1920);
        if (hasil.file.size < asli.size) ({ file: pakai, w, h } = hasil);
      } catch { /* dikirim apa adanya, server tetap mengompres */ }
      if (pakai.size > BATAS_UNGGAH) { kebesaran++; continue; }
      const total = daftar.reduce((n, f) => n + f.file.size, 0);
      if (total + pakai.size > maksTotal) { melewatiTotal++; continue; }
      daftar.push({ file: pakai, kunci: kunci(asli), url: URL.createObjectURL(pakai) });
      if (!banyak) {
        catatan.push(pakai !== asli
          ? `Foto dikompres: ${ukuran(asli.size)} menjadi ${ukuran(pakai.size)} (${w}×${h} px). Siap disimpan.`
          : `Foto sudah ringan (${ukuran(asli.size)}), diunggah tanpa diubah.`);
      }
    }
  } finally {
    delete input.dataset.sibuk;
    if (tombol) tombol.disabled = false;
  }

  if (ditolakFormat) catatan.push(`${ditolakFormat} file dilewati karena bukan JPG, PNG, atau WEBP.`);
  if (kembar) catatan.push(`${kembar} foto sudah ada di daftar.`);
  if (kebesaran) catatan.push(`${kebesaran} foto lebih dari 2 MB dan tidak bisa dikompres di browser ini; perkecil dulu lalu pilih lagi.`);
  if (kelebihan) catatan.push(`${kelebihan} foto tidak ditambahkan: paling banyak ${maksJumlah} foto sekali simpan.`);
  if (melewatiTotal) catatan.push(`${melewatiTotal} foto tidak ditambahkan karena total ukuran melewati batas server (${ukuran(maksTotal)}). Simpan dulu, lalu tambahkan sisanya.`);
  samakanInput(input, catatan.join(' '));
  if (!banyak && !daftar.length) tulis(catatan.join(' ') || 'Foto tidak bisa dipakai.', true);
});

/* Atur potongan foto: foto digeser di dalam bingkai [data-fokus-geser]. Nilainya CSS object-position "x% y%",
   disimpan di input tersembunyi di dalam bingkai dan dipakai kartu galeri. Bisa juga dengan tombol panah (Shift = langkah besar). */
const bacaFokus = el => (el.querySelector('img').style.objectPosition || '50% 50%').split(' ').map(parseFloat).map(n => (isNaN(n) ? 50 : n));
function pasangFokus(el, x, y) {
  const batas = n => Math.round(Math.min(100, Math.max(0, n)) * 10) / 10;
  const nilai = `${batas(x)}% ${batas(y)}%`;
  el.querySelector('img').style.objectPosition = nilai;
  const simpan = el.querySelector('input[type=hidden]');
  if (simpan) simpan.value = nilai;
  el._padaUbah?.(nilai);
}
function sisaGeser(el) {
  // Seberapa jauh foto (object-fit: cover) melebihi bingkai; hanya arah yang berlebih yang bisa digeser.
  const img = el.querySelector('img');
  const lb = el.clientWidth, tg = el.clientHeight;
  const skala = Math.max(lb / (img.naturalWidth || lb), tg / (img.naturalHeight || tg));
  return [(img.naturalWidth || lb) * skala - lb, (img.naturalHeight || tg) * skala - tg];
}
document.addEventListener('pointerdown', e => {
  const el = e.target.closest('[data-fokus-geser]');
  if (!el || e.button !== 0) return;
  e.preventDefault();
  el.focus({ preventScroll: true });
  try { el.setPointerCapture(e.pointerId); } catch { /* penunjuk tidak bisa ditangkap: tetap jalan selama di atas bingkai */ }
  el.classList.add('sedang-geser');
  const [x0, y0] = bacaFokus(el), [lebihX, lebihY] = sisaGeser(el), sx = e.clientX, sy = e.clientY;
  const gerak = ev => pasangFokus(el,
    lebihX > 0 ? x0 - (ev.clientX - sx) / lebihX * 100 : x0,
    lebihY > 0 ? y0 - (ev.clientY - sy) / lebihY * 100 : y0);
  const selesai = () => {
    el.classList.remove('sedang-geser');
    el.removeEventListener('pointermove', gerak);
    el.removeEventListener('pointerup', selesai);
    el.removeEventListener('pointercancel', selesai);
  };
  el.addEventListener('pointermove', gerak);
  el.addEventListener('pointerup', selesai);
  el.addEventListener('pointercancel', selesai);
});
document.addEventListener('keydown', e => {
  const el = e.target.closest?.('[data-fokus-geser]');
  const arah = { ArrowLeft: [-1, 0], ArrowRight: [1, 0], ArrowUp: [0, -1], ArrowDown: [0, 1] }[e.key];
  if (!el || e.target !== el || !arah) return;
  e.preventDefault();
  const langkah = e.shiftKey ? 15 : 5, [x, y] = bacaFokus(el);
  pasangFokus(el, x + arah[0] * langkah, y + arah[1] * langkah);
});

hydrate();
if (document.body.dataset.flash) toast(document.body.dataset.flash, document.body.dataset.flashJenis || 'success');

/* Tombol lihat/sembunyikan password di halaman login. */
$$('[data-lihat-sandi]').forEach(b => b.addEventListener('click', () => {
  const input = document.getElementById(b.dataset.lihatSandi);
  if (!input) return;
  const lihat = input.type === 'password';
  input.type = lihat ? 'text' : 'password';
  b.setAttribute('aria-pressed', String(lihat));
  b.setAttribute('aria-label', lihat ? 'Sembunyikan password' : 'Tampilkan password');
  input.focus();
}));
})();
