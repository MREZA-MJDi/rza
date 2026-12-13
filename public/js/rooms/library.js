/*
 * LIBRARY (portfolio). Cards are rendered by Blade; this file only enhances them:
 *   - category tabs + live search + "view all / featured" toggle
 *   - quick-view sheet (when admin view_mode = "panel"): fills the details panel without leaving the page
 *   - project page gallery (thumbnails, prev / next)
 * Without JS every card is still a normal link to its project page.
 *
 * Hooks (data attributes) used from the views:
 *   [data-lib] [data-grid] [data-card] [data-more] [data-empty] [data-count]
 *   [data-cat] [data-search] [data-toggle-all] [data-toggle-all-link] [data-view]
 *   [data-det] [data-f=client|tech|demo|src|page] [data-thumb] [data-gprev] [data-gnext]
 *   [data-gallery] [data-main] [data-shot] [data-prev] [data-next] [data-count]
 */

/* ============================== showcase ============================== */
function initShowcase(root) {
  let data = { projects: [] };
  try {
    data = JSON.parse(document.getElementById('lib-data').textContent);
  } catch {
    /* quick view is optional */
  }

  const cards = [...root.querySelectorAll('[data-card]')];
  const more = root.querySelector('[data-more]');
  const empty = root.querySelector('[data-empty]');
  const counter = root.querySelector('.showcase-foot [data-count]');
  const link = root.querySelector('[data-toggle-all-link]');
  const featured = Number(root.dataset.featured) || cards.length;
  const hasMore = cards.length > featured;

  const state = { cat: 'All', q: '', all: root.dataset.all === '1' };

  function render() {
    const showAll = state.all || state.cat !== 'All' || state.q !== '';
    let visible = 0;

    cards.forEach((card) => {
      const okCat = state.cat === 'All' || card.dataset.cat === state.cat;
      const okQuery = !state.q || card.dataset.q.includes(state.q);
      const okDefault = showAll || card.dataset.default === '1';
      const show = okCat && okQuery && okDefault;
      card.hidden = !show;
      if (show) visible += 1;
    });

    if (more) more.hidden = showAll || !hasMore;
    if (empty) empty.hidden = visible > 0;
    if (counter) counter.textContent = `${visible} / ${cards.length}`;
    if (link) link.textContent = state.all ? link.dataset.featuredLabel : link.dataset.allLabel;
  }

  root.querySelectorAll('[data-cat]').forEach((btn) => {
    btn.addEventListener('click', () => {
      state.cat = btn.dataset.cat;
      state.all = false;
      root.querySelectorAll('[data-cat]').forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
      render();
    });
  });

  const search = root.querySelector('[data-search]');
  if (search) {
    search.addEventListener('input', () => {
      state.q = search.value.trim().toLowerCase();
      render();
    });
  }

  root.querySelectorAll('[data-toggle-all], [data-toggle-all-link]').forEach((btn) => {
    btn.addEventListener('click', () => {
      state.all = !state.all;
      state.cat = 'All';
      root.querySelectorAll('[data-cat]').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.cat === 'All')));
      render();
    });
  });

  /* ---------- quick view ---------- */
  const det = document.querySelector('[data-det]');
  let current = 0;
  let offset = 0;

  function paintThumbs(project) {
    const thumbs = det.querySelectorAll('[data-thumb]');
    const images = project.gl && project.gl.length ? project.gl : project.img ? [project.img] : [];

    thumbs.forEach((el, i) => {
      el.classList.toggle('on', i === 1);
      el.style.setProperty('--g', project.g);
      el.style.backgroundImage = images.length ? `url("${images[(offset + i) % images.length]}")` : '';
    });

    const nav = det.querySelectorAll('[data-gprev], [data-gnext]');
    nav.forEach((b) => (b.hidden = images.length < 2));
  }

  function fill(index) {
    const project = data.projects[index];
    if (!project || !det) return;
    current = index;
    offset = 0;

    const set = (name, fn) => {
      const el = det.querySelector(`[data-f="${name}"]`);
      if (el) fn(el);
    };
    set('client', (el) => (el.textContent = project.client));
    set('tech', (el) => (el.textContent = project.tech));
    set('demo', (el) => (el.href = project.demo));
    set('src', (el) => (el.href = project.src));
    set('page', (el) => (el.href = project.page));
    paintThumbs(project);

    cards.forEach((card) => card.classList.toggle('is-sel', Number(card.dataset.index) === index));
  }

  if (root.dataset.mode === 'panel' && det) {
    root.addEventListener('click', (event) => {
      const btn = event.target.closest('[data-view]');
      if (!btn) return;
      event.preventDefault();
      fill(Number(btn.dataset.view));
      const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      det.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'center' });
    });

    const step = (dir) => {
      const project = data.projects[current];
      const total = project && project.gl && project.gl.length ? project.gl.length : 0;
      if (total < 2) return;
      offset = (offset + dir + total) % total;
      paintThumbs(project);
    };
    const prev = det.querySelector('[data-gprev]');
    const next = det.querySelector('[data-gnext]');
    if (prev) prev.addEventListener('click', () => step(-1));
    if (next) next.addEventListener('click', () => step(1));

    // first visible project is pre-rendered by Blade; sync the gallery thumbs with it
    const firstVisible = cards.find((c) => !c.hidden);
    fill(firstVisible ? Number(firstVisible.dataset.index) : 0);
  }

  render();
}

/* ============================== project gallery ============================== */
function initGallery(gallery) {
  const main = gallery.querySelector('[data-main]');
  const shots = [...gallery.querySelectorAll('[data-shot]')];
  const count = gallery.querySelector('[data-count]');
  if (!main || shots.length < 2) return;

  let index = 0;
  function go(n) {
    index = (n + shots.length) % shots.length;
    main.src = shots[index].dataset.shot;
    shots.forEach((b, i) => (i === index ? b.setAttribute('aria-current', 'true') : b.removeAttribute('aria-current')));
    if (count) count.textContent = `${index + 1} / ${shots.length}`;
  }

  shots.forEach((b, i) => b.addEventListener('click', () => go(i)));
  const prev = gallery.querySelector('[data-prev]');
  const next = gallery.querySelector('[data-next]');
  if (prev) prev.addEventListener('click', () => go(index - 1));
  if (next) next.addEventListener('click', () => go(index + 1));
}

const root = document.querySelector('[data-lib]');
if (root) initShowcase(root);
document.querySelectorAll('[data-gallery]').forEach(initGallery);
