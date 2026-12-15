import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const button = document.querySelector('[data-rza-app-menu]');
    const navigation = document.getElementById('rza-app-mobile-nav');

    if (!button || !navigation) return;

    const close = () => {
        navigation.hidden = true;
        button.setAttribute('aria-expanded', 'false');
    };

    button.addEventListener('click', () => {
        const expanded = button.getAttribute('aria-expanded') === 'true';
        button.setAttribute('aria-expanded', String(!expanded));
        navigation.hidden = expanded;
    });

    navigation.querySelectorAll('a').forEach((link) => link.addEventListener('click', close));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') close();
    });
});
