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

    const revealFrom = (targets, vars = {}) => {
        const {
            x = 0,
            y = 0,
            duration = 0.8,
            delay = 0,
            stagger = 0,
            trigger = targets,
            start = 'top 88%'
        } = vars;

        gsap.from(targets, {
            opacity: 0,
            x,
            y,
            duration,
            delay,
            stagger,
            ease: 'power3.out',
            force3D: true,
            clearProps: 'transform,opacity',
            scrollTrigger: trigger
                ? {
                      trigger,
                      start,
                      toggleActions: 'play none none none'
                  }
                : undefined
        });
    };

    // Hero & page-head masuk dari kiri/kanan
    const heroBody = document.querySelector('.hero__body');
    if (heroBody) {
        revealFrom(heroBody, { x: -36, duration: 0.9, trigger: null });
    }

    document.querySelectorAll('.page-head--split').forEach((head) => {
        const children = head.children;
        if (children[0]) revealFrom(children[0], { x: -30, duration: 0.85, trigger: null });
        if (children[1]) revealFrom(children[1], { x: 30, duration: 0.85, delay: 0.1, trigger: null });
    });

    document.querySelectorAll('.page-head:not(.page-head--split)').forEach((head) => {
        revealFrom(head, { x: -28, duration: 0.85, trigger: null });
    });

    // Section head dari kiri
    document.querySelectorAll('.section-head').forEach((head) => {
        revealFrom(head, { x: -24, duration: 0.75 });
    });

    // Feature cards (beranda) masuk bergantian kiri & kanan
    const featureGrid = document.querySelector('.feature-grid');
    if (featureGrid && featureGrid.children.length > 0) {
        Array.from(featureGrid.children).forEach((card, index) => {
            revealFrom(card, {
                x: index % 2 === 0 ? -32 : 32,
                duration: 0.8,
                delay: index * 0.1,
                trigger: featureGrid,
                start: 'top 86%'
            });
        });
    }

    // Teacher card dari kiri
    document.querySelectorAll('.teacher-card').forEach((card) => {
        revealFrom(card, { x: -32, duration: 0.85 });
    });

    // Pengurus grid (tentang) masuk bergantian kiri & kanan
    const pengurusGrid = document.querySelector('.pengurus-grid');
    if (pengurusGrid && pengurusGrid.children.length > 0) {
        Array.from(pengurusGrid.children).forEach((item, index) => {
            revealFrom(item, {
                x: index % 2 === 0 ? -32 : 32,
                duration: 0.8,
                delay: index * 0.08,
                trigger: pengurusGrid,
                start: 'top 86%'
            });
        });
    }

    // Timeline (tentang) bergantian kiri & kanan
    document.querySelectorAll('.timeline__item').forEach((item, index) => {
        revealFrom(item, {
            x: index % 2 === 0 ? -36 : 36,
            duration: 0.85
        });
    });

    // CTA band: teks dari kiri, tombol dari kanan
    document.querySelectorAll('.cta-band').forEach((band) => {
        const text = band.querySelector(':scope > div:first-child');
        const links = band.querySelector('.cta-band__links');
        if (text) revealFrom(text, { x: -30, trigger: band, start: 'top 88%' });
        if (links) revealFrom(links, { x: 30, delay: 0.1, trigger: band, start: 'top 88%' });
    });

    // Atribut helper opsional: data-reveal="left" / data-reveal="right"
    document.querySelectorAll('[data-reveal="left"]').forEach((el) => {
        revealFrom(el, { x: -36 });
    });
    document.querySelectorAll('[data-reveal="right"]').forEach((el) => {
        revealFrom(el, { x: 36 });
    });

    // Member grid: fade-up saat scroll (tanpa kedip) + hover tilt & scale
    const memberGrid = document.querySelector('.member-grid');
    if (memberGrid && memberGrid.children.length > 0) {
        const cards = Array.from(memberGrid.children);

        gsap.set(cards, { opacity: 0, y: 20 });

        window.ScrollTrigger.batch(cards, {
            start: 'top 92%',
            once: true,
            onEnter: batch => gsap.to(batch, {
                opacity: 1,
                y: 0,
                stagger: 0.05,
                duration: 0.45,
                ease: 'power2.out',
                force3D: true,
                clearProps: 'transform,opacity'
            })
        });

        // Tilt & Scale on hover
        cards.forEach(card => {
            const cardInner = card.querySelector('.member-card');
            if (!cardInner) return;

            cardInner.addEventListener('mousemove', (e) => {
                const rect = cardInner.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                cardInner.style.setProperty('--mx', `${x}px`);
                cardInner.style.setProperty('--my', `${y}px`);

                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                const rotateY = ((x - centerX) / centerX) * 10;
                const rotateX = ((centerY - y) / centerY) * 10;

                gsap.to(cardInner, {
                    rotationY: rotateY,
                    rotationX: rotateX,
                    scale: 1.05,
                    y: -8,
                    duration: 0.4,
                    ease: 'power2.out',
                    zIndex: 10
                });
            });

            cardInner.addEventListener('mouseleave', () => {
                gsap.to(cardInner, {
                    rotationY: 0,
                    rotationX: 0,
                    scale: 1,
                    y: 0,
                    duration: 0.6,
                    ease: 'power3.out',
                    zIndex: 1
                });
            });
        });
    }

    // Gallery grid: masuk bergantian kiri & kanan saat scroll
    const galleryItems = document.querySelectorAll('.gallery-grid > li');
    if (galleryItems.length > 0) {
        galleryItems.forEach((item, index) => {
            gsap.set(item, { opacity: 0, x: index % 2 === 0 ? -32 : 32 });
        });

        window.ScrollTrigger.batch(galleryItems, {
            start: 'top 90%',
            once: true,
            onEnter: batch => gsap.to(batch, {
                opacity: 1,
                x: 0,
                stagger: 0.06,
                duration: 0.55,
                ease: 'power2.out',
                force3D: true,
                clearProps: 'transform,opacity'
            })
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
