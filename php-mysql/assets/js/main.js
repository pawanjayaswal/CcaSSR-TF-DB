// CcaesiaDB front-end helpers
document.addEventListener('click', function (e) {
  // Copy-to-clipboard buttons: <button data-copy="#elementId">
  const b = e.target.closest('[data-copy]');
  if (!b) return;
  const el = document.querySelector(b.dataset.copy);
  if (!el) return;
  const txt = el.innerText.replace(/^\s*\d+\s/gm, '').replace(/\s+/g, '');
  navigator.clipboard.writeText(txt).then(() => {
    const o = b.textContent; b.textContent = 'Copied ✓';
    setTimeout(() => (b.textContent = o), 1500);
  });
});

// Load example sequence into BLAST box
function loadExample(id) {
  const ta = document.getElementById('query');
  const ex = document.getElementById(id);
  if (ta && ex) ta.value = ex.textContent.trim();
}
