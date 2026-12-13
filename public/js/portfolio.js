/* منطق صفحه‌ی نمونه‌کار. داده از window.PF می‌آید (ساخته‌شده در PortfolioController) */
(() => {
  const D = window.PF, P = D.projects, C = D.cfg;
  const $ = s => document.querySelector(s);
  const esc = s => String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
  const bg = p => p.img ? `url('${esc(p.img)}') center/cover,${p.g}` : p.g;
  const featured = () => { let f = P.filter(p => p.f); if (!f.length) f = P; return f.slice(0, C.featuredCount); };
  let cat = 'All', all = C.allFirst, cur = featured()[0] || P[0] || null, gi = 0;

  function cats() {
    const n = c => c === 'All' ? P.length : P.filter(p => p.c === c).length;
    $('#cats').innerHTML = ['All', ...D.cats].map(c =>
      `<button class="cat" type="button" data-c="${esc(c)}" aria-pressed="${c === cat}"${C.filter ? '' : ' disabled'}><span>${c === 'All' ? 'All Projects' : esc(c)}</span><i>${n(c)}</i></button>`).join('');
  }

  function works() {
    let l = P.filter(p => cat === 'All' || p.c === cat);
    if (!all && cat === 'All') l = featured();
    $('#works').innerHTML = l.map(p => {
      const view = C.viewMode === 'page'
        ? `<a class="btn" href="${esc(p.page)}">View Project <span>&rarr;</span></a>`
        : `<button class="btn" type="button" data-i="${P.indexOf(p)}">View Project <span>&rarr;</span></button>`;
      const play = C.play && p.demo && p.demo !== '#' ? `<a class="btn play" href="${esc(p.demo)}" target="_blank" rel="noopener" aria-label="Open demo of ${esc(p.t)}">&#9655;</a>` : '';
      return `<article class="pn card${p === cur ? ' sel' : ''}"><div class="th" style="--g:${bg(p)}"></div><span class="bd">${esc(p.b || p.c || '')}</span><h3>${esc(p.t)}</h3><p>${esc(p.d)}</p><div class="act">${view}${play}</div></article>`;
    }).join('') || '<p class="empty">No projects in this category yet.</p>';
    const b = $('#all');
    if (b) { b.hidden = P.length <= C.featuredCount && cat === 'All'; b.textContent = all ? 'Show Featured \u2190' : 'View All Projects \u2192'; }
  }

  function det() {
    if (!$('#dc') || !cur) return;
    $('#dc').textContent = cur.client; $('#dt').textContent = cur.tech;
    $('#dl').href = cur.demo; $('#ds').href = cur.src;
    document.querySelectorAll('.gal span').forEach((e, i) => {
      if (cur.gl.length) { e.style.setProperty('--g', `url('${esc(cur.gl[(gi + i) % cur.gl.length])}') center/cover,#222`); e.style.filter = 'none'; }
      else { e.style.setProperty('--g', bg(cur)); e.style.filter = `hue-rotate(${((gi + i) % 3) * 40}deg)`; }
      e.classList.toggle('on', i === 1);
    });
  }

  $('#cats').onclick = e => { const b = e.target.closest('.cat'); if (!b || b.disabled) return; cat = b.dataset.c; all = false; cats(); works(); };
  if ($('#all')) $('#all').onclick = () => { all = !all; cat = 'All'; cats(); works(); };
  $('#works').onclick = e => {
    const b = e.target.closest('[data-i]'); if (!b) return;
    cur = P[+b.dataset.i]; gi = 0; works(); det();
    const d = $('.det'); if (d) d.scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion:reduce)').matches ? 'auto' : 'smooth', block: 'center' });
  };
  const step = n => () => { const m = Math.max(cur ? cur.gl.length : 0, 3); gi = (gi + n + m) % m; det(); };
  if ($('#gp')) { $('#gp').onclick = step(-1); $('#gn').onclick = step(1); }
  cats(); works(); det();
})();
