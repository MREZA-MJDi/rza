(() => {
    'use strict';

    const menuButton = document.querySelector('.rza-menu-toggle');
    const mobileMenu = document.getElementById('rza-mobile-menu');

    if (menuButton && mobileMenu) {
        const closeMenu = () => {
            mobileMenu.hidden = true;
            menuButton.setAttribute('aria-expanded', 'false');
        };

        menuButton.addEventListener('click', () => {
            const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
            menuButton.setAttribute('aria-expanded', String(!isOpen));
            mobileMenu.hidden = isOpen;
        });

        mobileMenu.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMenu));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeMenu();
        });
    }

    const figure = document.querySelector('[data-figure-interaction]');
    if (figure) {
        let holdTimer = null;
        const begin = () => {
            figure.classList.add('is-charged');
            window.clearTimeout(holdTimer);
            holdTimer = window.setTimeout(() => figure.classList.remove('is-charged'), 1400);
        };
        const end = () => {
            window.clearTimeout(holdTimer);
            holdTimer = window.setTimeout(() => figure.classList.remove('is-charged'), 320);
        };
        figure.addEventListener('pointerdown', begin);
        figure.addEventListener('pointerup', end);
        figure.addEventListener('pointerleave', end);
        figure.addEventListener('pointercancel', end);
    }

    const revealItems = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.documentElement.classList.add('rza-motion-ready');
        const observer = new IntersectionObserver((entries, currentObserver) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    currentObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -35px 0px' });
        revealItems.forEach((item) => observer.observe(item));
    }

    document.querySelectorAll('[data-service-link]').forEach((link) => {
        link.addEventListener('click', () => {
            const select = document.querySelector('#rza-brief-form select[name="service"]');
            if (select) select.value = link.getAttribute('data-service-link') || '';
        });
    });

    const form = document.getElementById('rza-brief-form');
    const status = document.getElementById('rza-form-status');

    if (form && status) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            if (!form.reportValidity()) return;

            const submit = form.querySelector('button[type="submit"]');
            const originalText = submit.textContent;
            submit.disabled = true;
            submit.textContent = document.documentElement.lang === 'fa' ? 'در حال ارسال…' : 'Sending…';
            status.className = 'rza-form-status';
            status.textContent = '';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(form),
                    credentials: 'same-origin',
                });

                const payload = await response.json().catch(() => ({}));

                if (!response.ok) {
                    const firstError = payload.errors ? Object.values(payload.errors).flat()[0] : null;
                    if (response.status === 429) {
                        throw new Error(document.documentElement.lang === 'fa'
                            ? 'تعداد درخواست‌ها زیاد است. کمی بعد دوباره تلاش کنید.'
                            : 'Too many requests. Please try again shortly.');
                    }
                    throw new Error(firstError || payload.message || (document.documentElement.lang === 'fa'
                        ? 'ثبت درخواست انجام نشد. اطلاعات را بررسی و دوباره تلاش کنید.'
                        : 'The inquiry could not be submitted. Please review the form and try again.'));
                }

                status.classList.add('is-visible', 'is-success');
                status.textContent = payload.message || (document.documentElement.lang === 'fa'
                    ? 'درخواست شما ثبت شد. به‌زودی برای ادامه بررسی با شما تماس می‌گیریم.'
                    : 'Your inquiry has been recorded. We will follow up after reviewing it.');
                form.reset();
            } catch (error) {
                status.classList.add('is-visible', 'is-error');
                status.textContent = error instanceof TypeError
                    ? (document.documentElement.lang === 'fa'
                        ? 'ارتباط با سرور برقرار نشد. اتصال را بررسی و دوباره تلاش کنید.'
                        : 'Could not reach the server. Check your connection and try again.')
                    : error.message;
            } finally {
                submit.disabled = false;
                submit.textContent = originalText;
            }
        });
    }
})();
