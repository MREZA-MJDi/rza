(() => {
    'use strict';

    const $ = (selector, root = document) => root.querySelector(selector);
    const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

    // Responsive navigation
    const menuToggle = $('[data-menu-toggle]');
    const mainNav = $('[data-main-nav]');
    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', () => {
            const open = mainNav.classList.toggle('is-open');
            menuToggle.setAttribute('aria-expanded', String(open));
        });
        $$('.rza-main-nav a', mainNav).forEach(link => link.addEventListener('click', () => {
            mainNav.classList.remove('is-open');
            menuToggle.setAttribute('aria-expanded', 'false');
        }));
    }

    // Casebook section tabs
    const caseTabs = $('.rza-case-tabs a');
    caseTabs.forEach(tab => tab.addEventListener('click', () => {
        caseTabs.forEach(item => item.classList.toggle('is-active', item === tab));
    }));

    // Archive filtering and search
    const cards = $$('[data-project-card]');
    const filterButtons = $$('[data-project-filter]');
    const searchInput = $('[data-project-search]');
    const countOutput = $('[data-project-count]');
    const emptyState = $('[data-empty-state]');
    let activeFilter = 'all';
    let searchTerm = '';

    const updateProjects = () => {
        let visible = 0;
        cards.forEach(card => {
            const category = card.dataset.category || 'other';
            const text = card.textContent.toLowerCase();
            const matchesFilter = activeFilter === 'all' || category === activeFilter;
            const matchesSearch = !searchTerm || text.includes(searchTerm);
            const show = matchesFilter && matchesSearch;
            card.hidden = !show;
            if (show) visible += 1;
        });
        if (countOutput) countOutput.textContent = String(visible);
        if (emptyState) emptyState.hidden = visible !== 0;
        filterButtons.forEach(button => {
            const selected = (button.dataset.projectFilter || 'all') === activeFilter;
            button.classList.toggle('is-active', selected);
            button.setAttribute('aria-pressed', String(selected));
        });
    };

    filterButtons.forEach(button => button.addEventListener('click', () => {
        activeFilter = button.dataset.projectFilter || 'all';
        updateProjects();
    }));
    if (searchInput) searchInput.addEventListener('input', event => {
        searchTerm = event.target.value.trim().toLowerCase();
        updateProjects();
    });

    // Modal helpers
    const openModal = modal => {
        if (!modal) return;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('rza-modal-open');
        const focusable = $('input:not([type="hidden"]), textarea, select, button', modal.querySelector('.rza-modal-card'));
        if (focusable) focusable.focus();
    };
    const closeModal = modal => {
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        if (!$('.rza-modal.is-open')) document.body.classList.remove('rza-modal-open');
    };

    const contactModal = $('[data-contact-modal]');
    $$('[data-open-contact]').forEach(button => button.addEventListener('click', () => openModal(contactModal)));
    $$('[data-close-contact]').forEach(button => button.addEventListener('click', () => closeModal(contactModal)));

    // Submit the real Laravel contact endpoint and display validation feedback.
    const contactForm = $('[data-contact-form]');
    const feedback = $('[data-form-feedback]');
    if (contactForm) contactForm.addEventListener('submit', async event => {
        event.preventDefault();
        if (!contactForm.reportValidity()) return;

        const submitButton = $('button[type="submit"]', contactForm);
        if (submitButton) submitButton.disabled = true;
        if (feedback) feedback.textContent = 'Sending your request…';

        try {
            const response = await fetch(contactForm.action, {
                method: 'POST',
                body: new FormData(contactForm),
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
            });
            const result = await response.json();

            if (!response.ok) {
                const messages = result.errors
                    ? Object.values(result.errors).flat().join(' ')
                    : (result.message || 'Your request could not be sent.');
                throw new Error(messages);
            }

            if (feedback) feedback.textContent = result.message || 'Your request was sent successfully.';
            contactForm.reset();
        } catch (error) {
            if (feedback) feedback.textContent = error.message || 'A network error occurred. Please try again.';
        } finally {
            if (submitButton) submitButton.disabled = false;
        }
    });

    // Video preview supports a direct video URL or an embeddable YouTube/Vimeo URL.
    const videoModal = $('[data-video-modal]');
    const videoTitle = $('#video-modal-title');
    const videoFrame = $('[data-video-frame]');
    const embedVideoUrl = rawUrl => {
        if (!rawUrl) return null;
        try {
            const url = new URL(rawUrl, window.location.origin);
            if (!['http:', 'https:'].includes(url.protocol)) return null;
            if (url.hostname.includes('youtu.be')) return `https://www.youtube-nocookie.com/embed/${url.pathname.slice(1)}`;
            if (url.hostname.includes('youtube.com')) {
                const id = url.searchParams.get('v');
                return id ? `https://www.youtube-nocookie.com/embed/${id}` : rawUrl;
            }
            if (url.hostname.includes('vimeo.com')) return `https://player.vimeo.com/video/${url.pathname.split('/').filter(Boolean).pop()}`;
            return rawUrl;
        } catch (_) {
            return null;
        }
    };
    $$('[data-open-video]').forEach(button => button.addEventListener('click', () => {
        if (videoTitle) videoTitle.textContent = button.dataset.videoTitle || 'Project preview';
        if (videoFrame) {
            const url = embedVideoUrl(button.dataset.videoUrl || '');
            if (url && /\.(mp4|webm|ogg)(\?|$)/i.test(url)) {
                videoFrame.innerHTML = `<video controls playsinline preload="metadata"><source src="${url.replace(/"/g, '&quot;')}"></video>`;
            } else if (url) {
                videoFrame.innerHTML = `<iframe src="${url.replace(/"/g, '&quot;')}" title="Project video" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>`;
            } else {
                videoFrame.innerHTML = '<span>▷</span><p>No video preview is available for this project.</p>';
            }
        }
        openModal(videoModal);
    }));
    $$('[data-close-video]').forEach(button => button.addEventListener('click', () => {
        closeModal(videoModal);
        if (videoFrame) videoFrame.innerHTML = '<span>▷</span><p>No video preview is available.</p>';
    }));

    // Gallery image viewer
    $$('[data-gallery-image]').forEach(button => button.addEventListener('click', () => {
        const source = button.dataset.galleryImage;
        if (!source) return;
        const viewer = document.createElement('div');
        viewer.className = 'rza-lightbox';
        const closeButton = document.createElement('button');
        closeButton.type = 'button';
        closeButton.setAttribute('aria-label', 'Close image');
        closeButton.textContent = '×';
        const image = document.createElement('img');
        image.src = source;
        image.alt = 'Project gallery image';
        viewer.append(closeButton, image);
        document.body.appendChild(viewer);
        document.body.classList.add('rza-modal-open');
        const close = () => {
            viewer.remove();
            if (!$('.rza-modal.is-open')) document.body.classList.remove('rza-modal-open');
        };
        closeButton.addEventListener('click', close);
        viewer.addEventListener('click', event => { if (event.target === viewer) close(); });
    }));

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            closeModal(contactModal);
            closeModal(videoModal);
            const lightbox = $('.rza-lightbox');
            if (lightbox) lightbox.remove();
            if (!$('.rza-modal.is-open') && !$('.rza-lightbox')) document.body.classList.remove('rza-modal-open');
        }
    });

    updateProjects();
})();
