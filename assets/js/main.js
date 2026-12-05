(() => {
    const toggle = document.querySelector('.nav-toggle');
    const navigation = document.querySelector('#primary-navigation');
    const navLinks = document.querySelectorAll('.nav-link');
    const sections = document.querySelectorAll('.page-section[id]');

    if (!toggle || !navigation) return;

    const closeMenu = () => {
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Buka menu navigasi');
        navigation.classList.remove('is-open');
    };

    toggle.addEventListener('click', () => {
        const isOpen = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', String(!isOpen));
        toggle.setAttribute('aria-label', isOpen ? 'Buka menu navigasi' : 'Tutup menu navigasi');
        navigation.classList.toggle('is-open', !isOpen);
    });

    navLinks.forEach((link) => link.addEventListener('click', closeMenu));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeMenu();
    });

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                navLinks.forEach((link) => {
                    if (link.hash === `#${entry.target.id}`) {
                        link.setAttribute('aria-current', 'location');
                    } else {
                        link.removeAttribute('aria-current');
                    }
                });
            });
        }, { rootMargin: '-25% 0px -60% 0px' });

        sections.forEach((section) => observer.observe(section));
    }

    const galleryDialog = document.querySelector('#gallery-lightbox');
    const galleryItems = Array.from(document.querySelectorAll('.gallery-item'));

    if (galleryDialog && galleryItems.length > 0) {
        const lightboxImage = galleryDialog.querySelector('.lightbox-image');
        const lightboxCaption = galleryDialog.querySelector('.lightbox-caption');
        const lightboxPosition = galleryDialog.querySelector('.lightbox-position');
        const closeButton = galleryDialog.querySelector('.lightbox-close');
        const previousButton = galleryDialog.querySelector('.lightbox-previous');
        const nextButton = galleryDialog.querySelector('.lightbox-next');
        let activeGalleryIndex = 0;

        const showGalleryItem = (index) => {
            activeGalleryIndex = (index + galleryItems.length) % galleryItems.length;
            const item = galleryItems[activeGalleryIndex];
            lightboxImage.src = item.dataset.gallerySrc;
            lightboxImage.alt = item.dataset.galleryAlt || '';
            lightboxCaption.textContent = item.dataset.galleryCaption || '';
            lightboxPosition.textContent = `${activeGalleryIndex + 1} / ${galleryItems.length}`;
        };

        galleryItems.forEach((item, index) => {
            item.addEventListener('click', () => {
                showGalleryItem(index);
                galleryDialog.showModal();
            });
        });

        closeButton.addEventListener('click', () => galleryDialog.close());
        previousButton.addEventListener('click', () => showGalleryItem(activeGalleryIndex - 1));
        nextButton.addEventListener('click', () => showGalleryItem(activeGalleryIndex + 1));
        galleryDialog.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') showGalleryItem(activeGalleryIndex - 1);
            if (event.key === 'ArrowRight') showGalleryItem(activeGalleryIndex + 1);
        });
    }
})();
