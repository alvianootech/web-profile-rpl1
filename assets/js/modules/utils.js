export const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

let warnedMissingGsap = false;

export function getGsap() {
    if (typeof window.gsap !== 'undefined') {
        return window.gsap;
    }
    if (!warnedMissingGsap) {
        console.warn('GSAP tidak ditemukan. Animasi JS dilewati.');
        warnedMissingGsap = true;
    }
    return null;
}
