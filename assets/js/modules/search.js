import { prefersReducedMotion, getGsap } from './utils.js';

export function initSearch() {
    const search = document.getElementById('search-anggota');
    if (!search) return;

    const cards = Array.from(document.querySelectorAll('.member-grid > li'));
    const status = document.getElementById('search-status');
    const empty = document.getElementById('search-empty');
    const gsap = !prefersReducedMotion ? getGsap() : null;

    function applyFilter() {
        const query = search.value.trim().toLowerCase();
        let visible = 0;

        cards.forEach(function (card) {
            const text = (card.dataset.search || card.textContent).toLowerCase();
            const match = text.includes(query);

            if (gsap) {
                if (match && card.hidden) {
                    gsap.to(card, { opacity: 1, duration: 0.4, ease: 'power2.out', force3D: true });
                } else if (!match && !card.hidden) {
                    gsap.to(card, { opacity: 0, duration: 0.3, ease: 'power2.in', force3D: true });
                }
            }

            card.hidden = !match;
            if (match) visible++;
        });

        if (status) {
            status.textContent = query ? visible + ' anggota cocok' : '';
        }
        if (empty) {
            empty.hidden = visible !== 0;
        }
        if (window.ScrollTrigger) {
            window.ScrollTrigger.refresh();
        }
    }

    search.addEventListener('input', applyFilter);
}
