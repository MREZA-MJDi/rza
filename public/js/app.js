/*
 * Global script shared by legacy content pages.
 * Keep it framework-free: room-specific behaviour lives in js/rooms/{room}.js.
 */
document.documentElement.classList.add('js');

document.querySelectorAll('.flash').forEach((el) => {
    el.style.cursor = 'pointer';
    el.title = '✕';
    el.addEventListener('click', () => el.remove());
});

const menuButton = document.querySelector('[data-rza-legacy-menu]');
const mobileMenu = document.getElementById('rza-legacy-mobile');

if (menuButton && mobileMenu) {
    const closeMenu = () => {
        mobileMenu.hidden = true;
        menuButton.setAttribute('aria-expanded', 'false');
    };

    menuButton.addEventListener('click', () => {
        const expanded = menuButton.getAttribute('aria-expanded') === 'true';
        menuButton.setAttribute('aria-expanded', String(!expanded));
        mobileMenu.hidden = expanded;
    });

    mobileMenu.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMenu));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeMenu();
    });
}
