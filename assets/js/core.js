/* =====================================================================
 * CcaesiaDB static engine (GitHub Pages)
 * Loads data/*.csv in the browser and provides layout, search helpers,
 * pagination and CSV/FASTA export. No server or database needed.
 * ===================================================================== */
const SITE = {
  name: 'CcaesiaDB',
  title: 'Curcuma caesia Transcriptome SSR & Transcription Factor Database',
  repo: 'https://github.com/pawanjayaswal/CcaSSR-TF-DB',
  pages: 'https://pawanjayaswal.github.io/CcaSSR-TF-DB/',
  email: 'ccaesiadb@example.org',          // change to the real contact e-mail
  perPage: 25,
};
const SSR_TYPES = ['Mono', 'Di', 'Tri', 'Tetra', 'Penta', 'Hexa', 'Compound'];

/* ---------- small utilities ---------- */
const $ = (s, el = document) => el.querySelector(s);
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const fmt = n => Number(n).toLocaleString('en-IN');
const params = () => new URLSearchParams(location.search);
const P = (k, d = '') => String(params().get(k) ?? d).trim();
const enc = encodeURIComponent;

/* ---------- CSV loading (RFC-4180 parser, cached) ---------- */
function parseCSV(text) {
  const rows = []; let row = [], f = '', q = false;
  for (let i = 0; i < text.length; i++) {
    const c = text[i];
    if (q) {
      if (c === '"') { if (text[i + 1] === '"') { f += '"'; i++; } else q = false; }
      else f += c;
    } else if (c === '"') q = true;
    else if (c === ',') { row.push(f); f = ''; }
    else if (c === '\n' || c === '\r') {
      if (c === '\r' && text[i + 1] === '\n') i++;
      row.push(f); f = ''; if (row.length > 1 || row[0] !== '') rows.push(row); row = [];
    } else f += c;
  }
  if (f !== '' || row.length) { row.push(f); rows.push(row); }
  const head = rows.shift().map(h => h.replace(/^﻿/, '').trim());
  return rows.map(r => Object.fromEntries(head.map((h, i) => [h, r[i] ?? ''])));
}
const NUMERIC = new Set(['length', 'gc_content', 'repeat_count', 'ssr_length', 'start_pos', 'end_pos', 'is_perfect',
  'pair_no', 'fwd_tm', 'rev_tm', 'fwd_gc', 'rev_gc', 'product_size', 'identity']);
const _cache = {};
function loadTable(name) {
  return _cache[name] ??= fetch(`data/${name}.csv`, { cache: 'no-cache' })
    .then(r => { if (!r.ok) throw new Error(`data/${name}.csv (${r.status})`); return r.text(); })
    .then(t => parseCSV(t).map(o => { for (const k in o) if (NUMERIC.has(k) && o[k] !== '') o[k] = +o[k]; return o; }));
}
/* Sequences live in data/seq/<chunk>.tsv so that pages fetch only what they show */
const _seq = {};
function loadChunk(c) {
  return _seq[c] ??= fetch(`data/seq/${c}.tsv`, { cache: 'no-cache' })
    .then(r => { if (!r.ok) throw new Error(`data/seq/${c}.tsv (${r.status})`); return r.text(); })
    .then(t => new Map(t.trimEnd().split('\n').map(l => l.split('\t'))));
}
/** Fill t.sequence for the given transcript records */
async function withSeq(trs) {
  const chunks = [...new Set(trs.filter(t => t && t.sequence == null).map(t => t.chunk))];
  for (let i = 0; i < chunks.length; i += 6) await Promise.all(chunks.slice(i, i + 6).map(loadChunk));
  for (const t of trs) if (t && t.sequence == null) t.sequence = (await _seq[t.chunk]).get(t.transcript_id) || '';
  return trs;
}
/** Load several tables -> {name: rows}; also builds lookup maps */
async function DB(...names) {
  const out = {};
  const res = await Promise.all(names.map(n => loadTable(n === 'transcripts' ? 'transcripts_index' : n)));
  names.forEach((n, i) => out[n] = res[i]);
  if (out.transcripts) out.trById = new Map(out.transcripts.map(t => [t.transcript_id, t]));
  if (out.ssr) out.ssrById = new Map(out.ssr.map(s => [s.ssr_id, s]));
  return out;
}

/* ---------- layout ---------- */
const NAV = [
  ['about', 'index.html', 'About'],
  ['db', 'ssr_search.html', 'Database', [
    ['ssr_search.html', 'SSR Search'], ['perfect_ssr.html', 'Perfect SSR Search'], ['primer_search.html', 'Primer Search'],
    ['tf.html', 'Transcription Factors'], ['go_search.html', 'GO Search'], ['browse.html', 'Browse Transcripts']]],
  ['stats', 'statistics.html', 'Statistics'], ['blast', 'blast.html', 'BLAST'], ['tutorial', 'tutorial.html', 'Tutorial'],
  ['download', 'downloads.html', 'Download'], ['feedback', 'feedback.html', 'Feedback'], ['links', 'links.html', 'Links'],
  ['team', 'team.html', 'Team'], ['contact', 'contact.html', 'Contact Us'],
];
function layout(active) {
  const nav = NAV.map(([k, href, lbl, sub]) => sub
    ? `<li class="dd${k === active ? ' active' : ''}"><a href="${href}">${lbl} &#9662;</a><ul>${sub.map(([h, l]) => `<li><a href="${h}">${l}</a></li>`).join('')}</ul></li>`
    : `<li${k === active ? ' class="active"' : ''}><a href="${href}">${lbl}</a></li>`).join('');
  $('#site-header').outerHTML = `
<div class="topstrip"><div class="wrap"><span>Transcriptome Resource of <i>Curcuma caesia</i> Roxb. (Black Turmeric)</span>
<span class="hide-sm"><a href="${SITE.repo}" target="_blank" rel="noopener" style="color:#cfe2ff">&#9733; GitHub repository</a></span></div></div>
<header class="masthead"><div class="wrap mast-inner">
  <a class="brand" href="index.html">
    <svg class="logo" viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="30" fill="#fff"/><path d="M20 10c10 8 14 14 0 22s-10 14 0 22M44 10c-10 8-14 14 0 22s10 14 0 22" stroke="#0b4fa8" stroke-width="3.4" fill="none" stroke-linecap="round"/><path d="M24 18h16M22 26h20M22 38h20M24 46h16" stroke="#5aa9ff" stroke-width="2.6" stroke-linecap="round"/></svg>
    <span><strong>${SITE.name}</strong><em>${SITE.title}</em></span></a>
  <form class="quick" action="search.html" method="get" role="search">
    <input type="search" name="q" placeholder="Quick search: ID, motif or keyword (e.g. MYB, AG, curcumin)" value="${esc(P('q'))}">
    <button type="submit">Search</button></form>
</div>
<nav class="mainnav"><div class="wrap"><button class="navtoggle" onclick="document.body.classList.toggle('navopen')">&#9776; Menu</button><ul>${nav}</ul></div></nav>
</header>`;
  $('#site-footer').outerHTML = `
<footer class="footer"><div class="wrap foot-grid">
  <div><h4>${SITE.name}</h4><p>${SITE.title}. Genic SSR markers, primer pairs, transcription factors and functional annotation from the transcriptome of <i>Curcuma caesia</i>.</p>
    <p style="margin-top:10px"><a href="${SITE.repo}" target="_blank" rel="noopener" style="display:inline">Source code &amp; data on GitHub &#8599;</a></p></div>
  <div><h4>Database</h4><a href="ssr_search.html">SSR Search</a><a href="primer_search.html">Primer Search</a><a href="tf.html">Transcription Factors</a><a href="go_search.html">GO Search</a></div>
  <div><h4>Resources</h4><a href="downloads.html">Downloads</a><a href="blast.html">BLAST</a><a href="tutorial.html">Tutorial</a><a href="contact.html">Contact Us</a></div>
</div><div class="copy"><div class="wrap">&copy; ${new Date().getFullYear()} ${SITE.name} &middot; Hosted on GitHub Pages &middot; <a href="${SITE.pages}" style="color:#9fbbe0">${SITE.pages.replace('https://', '')}</a></div></div></footer>`;
}

/* ---------- rendering helpers ---------- */
function loading(el, msg = 'Loading data…') { el.innerHTML = `<div class="alert info">${msg}</div>`; }
function fail(el, e) { el.innerHTML = `<div class="alert err">Could not load data: ${esc(e.message)}. If you opened the file directly from disk, run a local web server (see README).</div>`; }
const linkSSR = id => `<a class="mono" href="ssr.html?id=${enc(id)}">${esc(id)}</a>`;
const linkTr = id => `<a class="mono" href="transcript.html?id=${enc(id)}">${esc(id)}</a>`;
const perfBadge = v => v ? '<span class="badge ok">Yes</span>' : '<span class="badge">No</span>';

/** cols: [[header, row=>html, cls]] ; paginated by ?page= */
function table(rows, cols, { paged = true } = {}) {
  const page = Math.max(1, +P('page', 1) || 1);
  const view = paged ? rows.slice((page - 1) * SITE.perPage, page * SITE.perPage) : rows;
  const off = paged ? (page - 1) * SITE.perPage : 0;
  return `<div class="tbl-wrap"><table class="data"><tr>${cols.map(c => `<th>${c[0]}</th>`).join('')}</tr>${view.map((r, i) =>
    `<tr>${cols.map(c => `<td class="${c[2] || ''}">${c[1](r, off + i)}</td>`).join('')}</tr>`).join('')}</table></div>` + (paged ? pager(rows.length, page) : '');
}
function pager(total, page) {
  const pages = Math.ceil(total / SITE.perPage); if (pages <= 1) return '';
  const u = n => { const q = params(); q.set('page', n); return '?' + q.toString(); };
  let h = '<nav class="pager">';
  if (page > 1) h += `<a href="${u(page - 1)}">&laquo; Prev</a>`;
  for (let i = Math.max(1, page - 3); i <= Math.min(pages, page + 3); i++) h += `<a class="${i === page ? 'active' : ''}" href="${u(i)}">${i}</a>`;
  if (page < pages) h += `<a href="${u(page + 1)}">Next &raquo;</a>`;
  return h + `<span class="pinfo">Page ${page} of ${pages} &middot; ${fmt(total)} records</span></nav>`;
}
function bars(rows, lw = 140) {
  const max = Math.max(1, ...rows.map(r => r[1]));
  return rows.map(([k, n]) => `<div class="hbar" style="grid-template-columns:${lw}px 1fr 60px"><span class="mono">${esc(k)}</span><div class="track"><div class="fill" style="width:${Math.round(100 * n / max)}%"></div></div><span class="v">${fmt(n)}</span></div>`).join('');
}
const countBy = (rows, key) => { const m = new Map(); rows.forEach(r => { const k = typeof key === 'function' ? key(r) : r[key]; m.set(k, (m.get(k) || 0) + 1); }); return [...m].sort((a, b) => b[1] - a[1]); };
/** Fill form fields from the URL so searches are bookmarkable */
function fillForm(form) { params().forEach((v, k) => { const el = form.elements[k]; if (!el || k === 'page') return; if (el.type === 'checkbox') el.checked = v === '1'; else el.value = v; }); }

/* ---------- sequences ---------- */
const wrapSeq = (s, w = 60) => s.match(new RegExp(`.{1,${w}}`, 'g'))?.join('\n') ?? '';
const revcomp = s => s.split('').reverse().map(c => ({ A: 'T', C: 'G', G: 'C', T: 'A' }[c] || 'N')).join('');
function highlightSeq(seq, start, end, w = 60) {
  let out = '';
  for (let i = 0; i < seq.length; i += w) {
    let line = '';
    for (let j = i; j < Math.min(i + w, seq.length); j++) line += (j + 1 >= start && j + 1 <= end) ? `<mark>${seq[j]}</mark>` : seq[j];
    out += `<span class="ln">${String(i + 1).padStart(6)}</span> ${line.replaceAll('</mark><mark>', '')}\n`;
  }
  return out;
}

/* ---------- downloads ---------- */
function saveFile(name, text, type = 'text/plain') {
  const a = document.createElement('a');
  a.href = URL.createObjectURL(new Blob([text], { type: type + ';charset=utf-8' }));
  a.download = name; document.body.appendChild(a); a.click(); a.remove();
  setTimeout(() => URL.revokeObjectURL(a.href), 2000);
}
const csvCell = v => /[",\n]/.test(String(v)) ? `"${String(v).replaceAll('"', '""')}"` : String(v ?? '');
function saveCSV(name, rows, cols) { saveFile(name, [cols.join(','), ...rows.map(r => cols.map(c => csvCell(r[c])).join(','))].join('\n') + '\n', 'text/csv'); }
function saveFASTA(name, recs) { saveFile(name, recs.map(([h, s]) => `>${h}\n${wrapSeq(s)}`).join('\n') + '\n'); }

/* ---------- shared SSR filter (search + export) ---------- */
function filterSSR(db, f) {
  const motif = (f.motif || '').toUpperCase().replace(/[^ACGT]/g, '');
  const ann = (f.annotation || '').toLowerCase(), id = (f.ssr_id || '').toLowerCase();
  return db.ssr.filter(s =>
    (!id || s.ssr_id.toLowerCase().includes(id)) &&
    (!f.ssr_type || s.ssr_type === f.ssr_type) &&
    (!motif || s.motif === motif) &&
    (!ann || (db.trById.get(s.transcript_id)?.annotation || '').toLowerCase().includes(ann)) &&
    (f.min_rep === '' || f.min_rep == null || s.repeat_count >= +f.min_rep) &&
    (f.max_rep === '' || f.max_rep == null || s.repeat_count <= +f.max_rep) &&
    (!f.perfect || s.is_perfect === 1));
}
const SSR_COLS = ['ssr_id', 'transcript_id', 'ssr_type', 'motif_repeat', 'motif', 'repeat_count', 'ssr_length', 'start_pos', 'end_pos', 'is_perfect', 'annotation'];
const withAnnot = (db, rows) => rows.map(s => ({ ...s, annotation: db.trById.get(s.transcript_id)?.annotation || '' }));

/* copy buttons: <button data-copy="#id"> */
document.addEventListener('click', e => {
  const b = e.target.closest('[data-copy]'); if (!b) return;
  const t = $(b.dataset.copy).innerText.replace(/^\s*\d+\s/gm, '').replace(/\s+/g, '');
  navigator.clipboard.writeText(t).then(() => { const o = b.textContent; b.textContent = 'Copied ✓'; setTimeout(() => b.textContent = o, 1500); });
});
