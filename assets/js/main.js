import { initNav } from './modules/nav.js';
import { initAnimations } from './modules/animations.js';
import { initSearch } from './modules/search.js';
import { initLightbox } from './modules/lightbox.js';
import { initModalSiswa } from './modules/modal-siswa.js';

function initApp() {
    const initializers = [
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
