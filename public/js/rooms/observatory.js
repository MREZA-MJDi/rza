/*
 * OBSERVATORY: "light the stars" progress, stored in this browser only (localStorage).
 * No account or backend needed. Key: rza:obs:{course-slug} -> ["lesson-slug", ...]
 *
 *  - course page : .sky-panel[data-course] lights finished stars + updates the counter
 *  - lesson page : .lesson[data-course][data-lesson] has a [data-complete] toggle button
 */
const key = (course) => `rza:obs:${course}`;

function read(course) {
  try {
    return new Set(JSON.parse(localStorage.getItem(key(course)) || '[]'));
  } catch {
    return new Set();
  }
}

function write(course, done) {
  try {
    localStorage.setItem(key(course), JSON.stringify([...done]));
  } catch {
    /* private mode / quota: progress simply is not remembered */
  }
}

/* ---------- course page ---------- */
const sky = document.querySelector('.sky-panel[data-course]');
if (sky) {
  const done = read(sky.dataset.course);
  const total = Number(sky.dataset.total) || 0;
  let lit = 0;

  document.querySelectorAll('[data-lesson]').forEach((el) => {
    const on = done.has(el.dataset.lesson);
    el.classList.toggle('on', on);
    if (on && el.closest('.sky')) lit += 1;
  });

  const label = sky.querySelector('[data-progress]');
  if (label) {
    label.textContent = (sky.dataset.progressLabel || ':n / :total')
      .replace(':n', String(lit))
      .replace(':total', String(total));
  }
}

/* ---------- lesson page ---------- */
const lesson = document.querySelector('.lesson[data-course][data-lesson]');
const button = lesson && lesson.querySelector('[data-complete]');
if (lesson && button) {
  const { course, lesson: slug } = lesson.dataset;
  const done = read(course);
  const text = button.querySelector('span');

  const paint = () => {
    const on = done.has(slug);
    button.setAttribute('aria-pressed', String(on));
    if (text) text.textContent = on ? button.dataset.on : button.dataset.off;
  };

  button.addEventListener('click', () => {
    if (done.has(slug)) done.delete(slug);
    else done.add(slug);
    write(course, done);
    paint();
  });

  paint();
}
