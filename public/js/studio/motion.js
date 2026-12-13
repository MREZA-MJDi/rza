document.addEventListener('DOMContentLoaded', () => {
    if (!window.gsap || !window.ScrollTrigger) return;
    gsap.registerPlugin(ScrollTrigger);

    gsap.matchMedia().add('(prefers-reduced-motion: no-preference)', () => {
        gsap.from('[data-hero] > *', { y: 36, autoAlpha: 0, duration: 0.8, stagger: 0.12, ease: 'power3.out' });

        const cards = gsap.utils.toArray('main .kard, main .torn-card, main .lab-card');
        // CSS transitions on transform would fight the tween
        gsap.set(cards, { y: 40, autoAlpha: 0, transition: 'none' });
        ScrollTrigger.batch(cards, {
            start: 'top 88%',
            once: true,
            onEnter: batch => gsap.to(batch, {
                y: 0, autoAlpha: 1, duration: 0.7, stagger: 0.1, ease: 'back.out(1.4)',
                clearProps: 'transform,transition,opacity,visibility',
            }),
        });
    });
});
