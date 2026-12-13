/* STUDY: filter the pinned notes by kind (trick / article). Markup: resources/views/tricks/index.blade.php */
const chips = document.getElementById('chips');
const notes = document.getElementById('notes');

if (chips && notes) {
  chips.addEventListener('click', (event) => {
    const chip = event.target.closest('[data-kind]');
    if (!chip) return;

    chips.querySelectorAll('[data-kind]').forEach((c) => c.setAttribute('aria-pressed', String(c === chip)));
    notes.querySelectorAll('[data-kind]').forEach((note) => {
      note.hidden = chip.dataset.kind !== 'all' && note.dataset.kind !== chip.dataset.kind;
    });
  });
}
