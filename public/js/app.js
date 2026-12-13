/*
 * Global script (loaded on every page as an ES module; no build step needed).
 * Room-specific behaviour lives in js/rooms/{room}.js and is loaded by layouts/base
 * only when that file exists. Keep this file tiny and framework-free.
 */
document.documentElement.classList.add('js');

// Flash messages can be dismissed with a click.
document.querySelectorAll('.flash').forEach((el) => {
  el.style.cursor = 'pointer';
  el.title = '✕';
  el.addEventListener('click', () => el.remove());
});
