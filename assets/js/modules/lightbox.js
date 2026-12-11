export function initLightbox() {
    const lightbox = document.getElementById('lightbox');
    if (!lightbox) return;

    const image = lightbox.querySelector('.lightbox__image');
    const caption = lightbox.querySelector('.lightbox__caption');
    const closeButton = lightbox.querySelector('.lightbox__close');
    let activeGalleryCard = null;
    let galleryScrollX = 0;
    let galleryScrollY = 0;

    function restoreGalleryPosition() {
        if (activeGalleryCard) {
            activeGalleryCard.focus({ preventScroll: true });
            activeGalleryCard = null;
        }
        window.scrollTo(galleryScrollX, galleryScrollY);
    }

    function closeLightbox() {
        lightbox.classList.remove('lightbox-visible');
        if (typeof lightbox.close === 'function') {
            lightbox.close();
        } else {
            lightbox.removeAttribute('open');
        }
        restoreGalleryPosition();
    }

    document.querySelectorAll('.gallery-card').forEach(function (card) {
        card.addEventListener('click', function () {
            const src = card.dataset.src || '';
            const text = card.dataset.caption || '';

            activeGalleryCard = card;
            galleryScrollX = window.scrollX;
            galleryScrollY = window.scrollY;

            image.src = src;
            image.alt = text;
            caption.textContent = text;
            lightbox.classList.add('lightbox-visible');

            if (typeof lightbox.showModal === 'function') {
                lightbox.showModal();
            } else {
                lightbox.setAttribute('open', '');
            }
            window.scrollTo(galleryScrollX, galleryScrollY);
        });
    });

    if (closeButton) {
        closeButton.addEventListener('click', closeLightbox);
    }

    lightbox.addEventListener('click', function (event) {
        if (event.target === lightbox) closeLightbox();
    });

    lightbox.addEventListener('close', function () {
        lightbox.classList.remove('lightbox-visible');
        restoreGalleryPosition();
    });
}
