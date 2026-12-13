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

    // Archive filtering and optional search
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
            const category = card.dataset.category || 'all';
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
            if (button.tagName === 'BUTTON') button.setAttribute('aria-pressed', String(selected));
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
        const focusable = $('input, textarea, select, button', modal.querySelector('.rza-modal-card'));
        if (focusable) window.setTimeout(() => focusable.focus(), 50);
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
                videoFrame.innerHTML = '<span>▷</span><p>Add a project video URL to the project data to enable playback.</p>';
            }
        }
        openModal(videoModal);
    }));
    $$('[data-close-video]').forEach(button => button.addEventListener('click', () => {
        closeModal(videoModal);
        if (videoFrame) videoFrame.innerHTML = '<span>▷</span><p>Connect a project video URL to display it here.</p>';
    }));

    // Gallery image viewer
    $$('[data-gallery-image]').forEach(button => button.addEventListener('click', () => {
        const source = button.dataset.galleryImage;
        if (!source) return;
        const viewer = document.createElement('div');
        viewer.className = 'rza-lightbox';
        viewer.innerHTML = `<button type="button" aria-label="Close image">×</button><img src="${source.replace(/"/g, '&quot;')}" alt="Project gallery image">`;
        document.body.appendChild(viewer);
        document.body.classList.add('rza-modal-open');
        const close = () => {
            viewer.remove();
            if (!$('.rza-modal.is-open')) document.body.classList.remove('rza-modal-open');
        };
        $('button', viewer).addEventListener('click', close);
        viewer.addEventListener('click', event => { if (event.target === viewer) close(); });
    }));

    // Frontend-only brief form. Connect this event to a Laravel endpoint when backend is ready.
    const contactForm = $('[data-contact-form]');
    const feedback = $('[data-form-feedback]');
    if (contactForm) contactForm.addEventListener('submit', event => {
        event.preventDefault();
        if (!contactForm.reportValidity()) return;
        if (feedback) feedback.textContent = 'Your brief is ready. Connect this form to your Laravel endpoint to submit it.';
        contactForm.reset();
    });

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
