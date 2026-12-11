import { prefersReducedMotion, getGsap } from './utils.js';

export function initAnimations() {
    if (prefersReducedMotion) return;

    const gsap = getGsap();
    if (!gsap) return;

    if (typeof window.ScrollTrigger === 'undefined') {
        console.warn('ScrollTrigger tidak ditemukan. Animasi scroll dilewati.');
        return;
    }

    gsap.registerPlugin(window.ScrollTrigger);

    // Scroll reveal animation
    const revealElements = document.querySelectorAll(
        '.section, .gallery-card, .timeline-item'
    );

    revealElements.forEach(function (el) {
        gsap.from(el, {
            opacity: 0,
            y: 12,
            duration: 0.9,
            ease: 'power3.out',
            force3D: true,
            scrollTrigger: {
                trigger: el,
                start: 'top 90%',
                toggleActions: 'play none none none'
            }
        });
    });

    // Stat cards stagger on scroll
    const statGrid = document.querySelector('.stats-grid');
    if (statGrid && statGrid.children.length > 0) {
        gsap.from(statGrid.children, {
            opacity: 0,
            y: 8,
            duration: 0.8,
            stagger: 0.15,
            ease: 'power3.out',
            force3D: true,
            scrollTrigger: {
                trigger: statGrid,
                start: 'top 85%',
                toggleActions: 'play none none none'
            }
        });
    }

    // Gallery grid stagger
    const galleryGrid = document.querySelector('.gallery-grid');
    if (galleryGrid && galleryGrid.children.length > 0) {
        gsap.from(galleryGrid.children, {
            opacity: 0,
            y: 8,
            duration: 0.8,
            stagger: 0.15,
            ease: 'power3.out',
            force3D: true,
            scrollTrigger: {
                trigger: galleryGrid,
                start: 'top 85%',
                toggleActions: 'play none none none'
            }
        });
    }

    // Count up stat numbers on scroll
    const statNumbers = document.querySelectorAll('.stat-card strong');
    statNumbers.forEach(function (el) {
        const finalValue = parseInt(el.textContent, 10);
        if (!isNaN(finalValue) && finalValue > 0) {
            const obj = { value: 0 };
            gsap.to(obj, {
                value: finalValue,
                duration: 1.2,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: el.closest('.stat-card'),
                    start: 'top 85%',
                    once: true
                },
                onUpdate: function () {
                    el.textContent = Math.floor(obj.value);
                }
            });
        }
    });
}
