(() => {
    'use strict';

    const mobileQuery = window.matchMedia('(max-width: 992px)');
    const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');

    function initNavigation() {
        const toggle = document.querySelector('.nav-toggle');
        const navigation = document.querySelector('#primary-navigation');
        if (!toggle || !navigation) return;

        const closeMenu = ({ returnFocus = false } = {}) => {
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', toggle.dataset.openLabel || '');
            navigation.classList.remove('is-open');
            if (returnFocus) toggle.focus();
        };

        toggle.addEventListener('click', () => {
            const willOpen = toggle.getAttribute('aria-expanded') !== 'true';
            toggle.setAttribute('aria-expanded', String(willOpen));
            toggle.setAttribute('aria-label', willOpen
                ? (toggle.dataset.closeLabel || '')
                : (toggle.dataset.openLabel || ''));
            navigation.classList.toggle('is-open', willOpen);
        });

        navigation.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', (event) => {
                closeMenu();
                const targetUrl = new URL(link.href, window.location.href);
                const normalizePage = (pathname) => pathname.endsWith('/') ? `${pathname}index.php` : pathname;
                const samePage = normalizePage(targetUrl.pathname) === normalizePage(window.location.pathname);
                const target = targetUrl.hash ? document.querySelector(targetUrl.hash) : null;

                if (!samePage || !target) return;
                event.preventDefault();
                window.history.pushState(null, '', targetUrl.hash);
                target.scrollIntoView({ behavior: reducedMotionQuery.matches ? 'auto' : 'smooth', block: 'start' });
                setActiveAnchor(target.id);
            });
        });

        document.addEventListener('click', (event) => {
            if (toggle.getAttribute('aria-expanded') === 'true'
                && !navigation.contains(event.target)
                && !toggle.contains(event.target)) {
                closeMenu();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
                closeMenu({ returnFocus: true });
            }
        });

        const closeAtDesktop = (event) => {
            if (!event.matches) closeMenu();
        };
        if (typeof mobileQuery.addEventListener === 'function') {
            mobileQuery.addEventListener('change', closeAtDesktop);
        } else {
            mobileQuery.addListener(closeAtDesktop);
        }

        if (window.location.hash) {
            const initialTarget = document.querySelector(window.location.hash);
            if (initialTarget?.dataset.navSection) setActiveAnchor(initialTarget.id);
        }
    }

    function setActiveAnchor(sectionId) {
        document.querySelectorAll('.nav-link').forEach((link) => {
            const active = link.dataset.navAnchor === sectionId;
            link.classList.toggle('is-active', active);
            if (active) link.setAttribute('aria-current', link.dataset.navAnchor ? 'location' : 'page');
            else link.removeAttribute('aria-current');
        });
    }

    function initScrollSpy() {
        const sections = document.querySelectorAll('[data-nav-section]');
        if (!sections.length || !('IntersectionObserver' in window)) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) setActiveAnchor(entry.target.id);
            });
        }, { rootMargin: '-25% 0px -60% 0px', threshold: 0 });

        sections.forEach((section) => observer.observe(section));
    }

    function initHeaderShadow() {
        const header = document.querySelector('#site-header');
        if (!header) return;

        const updateShadow = () => header.classList.toggle('is-scrolled', window.scrollY > 2);
        updateShadow();
        window.addEventListener('scroll', updateShadow, { passive: true });
    }

    function initLightbox() {
        const dialog = document.querySelector('#gallery-lightbox');
        const galleryItems = Array.from(document.querySelectorAll('.gallery-item'));
        if (!dialog || !galleryItems.length || typeof dialog.showModal !== 'function') return;

        const image = dialog.querySelector('.gallery-lightbox__image');
        const placeholder = dialog.querySelector('.gallery-lightbox__placeholder');
        const caption = dialog.querySelector('.gallery-lightbox__caption');
        const counter = dialog.querySelector('.gallery-lightbox__count');
        const closeButton = dialog.querySelector('.gallery-lightbox__close');
        const previousButton = dialog.querySelector('.gallery-lightbox__previous');
        const nextButton = dialog.querySelector('.gallery-lightbox__next');
        const stage = dialog.querySelector('.gallery-lightbox__stage');
        if (!image || !placeholder || !caption || !counter || !closeButton || !previousButton || !nextButton || !stage) return;

        let visibleItems = [];
        let activeIndex = 0;
        let lastTrigger = null;
        let previousBodyOverflow = '';
        let touchStart = null;

        const showItem = (index) => {
            if (!visibleItems.length) return;
            activeIndex = (index + visibleItems.length) % visibleItems.length;
            const item = visibleItems[activeIndex];
            const src = item.dataset.gallerySrc || '';
            const alt = item.dataset.galleryAlt || '';

            if (src) {
                image.src = src;
                image.alt = alt;
                image.hidden = false;
                placeholder.hidden = true;
            } else {
                image.removeAttribute('src');
                image.alt = '';
                image.hidden = true;
                placeholder.setAttribute('aria-label', alt || placeholder.dataset.defaultLabel || '');
                placeholder.hidden = false;
            }

            caption.textContent = item.dataset.galleryCaption || alt;
            counter.textContent = `${activeIndex + 1} / ${visibleItems.length}`;
            previousButton.disabled = visibleItems.length < 2;
            nextButton.disabled = visibleItems.length < 2;
        };

        galleryItems.forEach((item) => {
            item.addEventListener('click', () => {
                visibleItems = galleryItems.filter((galleryItem) => !galleryItem.hidden);
                activeIndex = visibleItems.indexOf(item);
                if (activeIndex < 0) return;

                lastTrigger = item;
                previousBodyOverflow = document.body.style.overflow;
                document.body.style.overflow = 'hidden';
                showItem(activeIndex);
                dialog.showModal();
                closeButton.focus();
            });
        });

        closeButton.addEventListener('click', () => dialog.close());
        previousButton.addEventListener('click', () => showItem(activeIndex - 1));
        nextButton.addEventListener('click', () => showItem(activeIndex + 1));

        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) dialog.close();
        });

        dialog.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                showItem(activeIndex - 1);
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                showItem(activeIndex + 1);
            }
        });

        stage.addEventListener('touchstart', (event) => {
            if (event.touches.length === 1) {
                touchStart = { x: event.touches[0].clientX, y: event.touches[0].clientY };
            }
        }, { passive: true });

        stage.addEventListener('touchend', (event) => {
            if (!touchStart || !event.changedTouches.length) return;
            const touchEnd = event.changedTouches[0];
            const deltaX = touchEnd.clientX - touchStart.x;
            const deltaY = touchEnd.clientY - touchStart.y;
            touchStart = null;
            if (Math.abs(deltaX) < 48 || Math.abs(deltaX) < Math.abs(deltaY)) return;
            showItem(activeIndex + (deltaX < 0 ? 1 : -1));
        }, { passive: true });

        dialog.addEventListener('close', () => {
            document.body.style.overflow = previousBodyOverflow;
            if (lastTrigger?.isConnected) {
                try {
                    lastTrigger.focus({ preventScroll: true });
                } catch {
                    lastTrigger.focus();
                }
            }
            lastTrigger = null;
            touchStart = null;
        });
    }

    function initGalleryFilters() {
        const filters = Array.from(document.querySelectorAll('[data-gallery-filter]'));
        const items = Array.from(document.querySelectorAll('.gallery-item'));
        if (!filters.length || !items.length) return;

        filters.forEach((filter) => {
            filter.addEventListener('click', () => {
                const category = filter.dataset.galleryFilter || 'all';
                filters.forEach((button) => {
                    const active = button === filter;
                    button.classList.toggle('is-active', active);
                    button.setAttribute('aria-pressed', String(active));
                });
                items.forEach((item) => {
                    item.hidden = category !== 'all' && item.dataset.galleryCategory !== category;
                });
            });
        });
    }

    function initSite() {
        initNavigation();
        initScrollSpy();
        initHeaderShadow();
        initGalleryFilters();
        initLightbox();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSite, { once: true });
    } else {
        initSite();
    }
})();
