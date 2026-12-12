import { initNav } from './modules/nav.js';
import { initAnimations } from './modules/animations.js';
import { initSearch } from './modules/search.js';
import { initLightbox } from './modules/lightbox.js';
import { initModalSiswa } from './modules/modal-siswa.js';

function initPhotoSkeleton() {
    const selector = [
        '.member-card__photo img',
        '.hero__media img',
        '.feature-card img',
        '.gallery-card img',
        '.teacher-card > img',
        '.person-card__avatar--photo',
    ].join(', ');

    document.querySelectorAll(selector).forEach((img) => {
        const done = () => {
            img.classList.add('is-loaded');
            img.parentElement?.classList.add('is-loaded');
        };
        if (img.complete) {
            done();
        } else {
            img.addEventListener('load', done, { once: true });
            img.addEventListener('error', done, { once: true });
        }
    });
}

function initApp() {
    const initializers = [
        ['photo-skeleton', initPhotoSkeleton],
        ['nav', initNav],
        ['animations', initAnimations],
        ['search', initSearch],
        ['lightbox', initLightbox],
        ['modal-siswa', initModalSiswa],
    ];

    for (const [name, init] of initializers) {
        try {
            init();
        } catch (err) {
            console.error(`Gagal inisialisasi modul ${name}:`, err);
        }
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp);
} else {
    initApp();
}
