// Register GSAP plugins
gsap.registerPlugin(ScrollTrigger);

// Respect user's motion preferences
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.addEventListener('DOMContentLoaded', function () {
    // ===== NAVIGATION TOGGLE =====
    const toggle = document.querySelector('.nav-toggle');
    const menu = document.querySelector('.nav-menu');

    if (toggle && menu) {
        function closeMenu() {
            menu.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Buka menu');
        }

        toggle.addEventListener('click', function () {
            const isOpen = menu.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(isOpen));
            toggle.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
        });

        menu.addEventListener('click', function (event) {
            if (event.target.closest('a')) closeMenu();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeMenu();
        });
    }

    // ===== SCROLL REVEAL ANIMATION =====
    // Apply fade + slide up to sections entering viewport
    if (!prefersReducedMotion) {
        const revealElements = document.querySelectorAll(
            '.section, .gallery-card, .timeline-item'
        );

        revealElements.forEach(function(el) {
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
    }

    // ===== STAGGER ANIMATION =====
    // Stat cards stagger on scroll
    if (!prefersReducedMotion) {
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
    }

    // ===== NUMBER COUNTER ANIMATION =====
    // Count up stat numbers on scroll
    if (!prefersReducedMotion) {
        const statNumbers = document.querySelectorAll('.stat-card strong');
        statNumbers.forEach(function(el) {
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
                    onUpdate: function() {
                        el.textContent = Math.floor(obj.value);
                    }
                });
            }
        });
    }

    // ===== SEARCH/FILTER ANIMATION =====
    const search = document.getElementById('search-anggota');
    if (search) {
        const cards = Array.from(document.querySelectorAll('.member-grid > li'));
        const status = document.getElementById('search-status');
        const empty = document.getElementById('search-empty');

        function applyFilter() {
            const query = search.value.trim().toLowerCase();
            let visible = 0;

            cards.forEach(function (card) {
                const text = (card.dataset.search || card.textContent).toLowerCase();
                const match = text.includes(query);

                if (!prefersReducedMotion) {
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
        }

        search.addEventListener('input', applyFilter);
    }

    // ===== LIGHTBOX =====
    const lightbox = document.getElementById('lightbox');
    if (lightbox) {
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
    // If lightbox doesn't exist on this page, that's okay - no error

    // ===== MODAL SISWA =====
    const modalSiswa = document.getElementById('modal-siswa');
    if (modalSiswa) {
        const modalFoto = document.getElementById('modal-siswa-foto');
        const modalInitials = document.getElementById('modal-siswa-initials');
        const modalNama = document.getElementById('modal-siswa-nama');
        const modalJabatan = document.getElementById('modal-siswa-jabatan');
        const modalTentang = document.getElementById('modal-siswa-tentang');
        const modalSosmed = document.getElementById('modal-siswa-sosmed');
        const closeBtn = document.getElementById('modal-siswa-close');

        function openModalSiswa(data) {
            if (!data) return;

            // Foto & Initials
            if (data.foto) {
                modalFoto.src = data.foto;
                modalFoto.alt = 'Foto ' + (data.nama || '');
                modalFoto.hidden = false;
                modalInitials.hidden = true;
            } else {
                modalFoto.hidden = true;
                modalInitials.hidden = false;
                modalInitials.textContent = data.initials || '';
            }

            // Nama, Jabatan & Biodata
            modalNama.textContent = data.nama || '';
            modalJabatan.textContent = data.jabatan || 'Anggota';
            modalTentang.textContent = data.tentang_saya || data.deskripsi_singkat || 'Belum ada biodata singkat.';

            // Media Sosial
            modalSosmed.innerHTML = '';
            const sosmed = data.sosmed || {};
            let hasSosmed = false;

            const iconMap = {
                instagram: {
                    label: 'Instagram',
                    svg: '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>'
                },
                github: {
                    label: 'GitHub',
                    svg: '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg>'
                },
                tiktok: {
                    label: 'TikTok',
                    svg: '<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.29 0 .58.04.86.12V9.42a6.34 6.34 0 0 0-.86-.06 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.41a8.27 8.27 0 0 0 4.77 1.72V6.69z"/></svg>'
                }
            };

            for (const [platform, url] of Object.entries(sosmed)) {
                if (url && url.trim() !== '') {
                    hasSosmed = true;
                    const meta = iconMap[platform.toLowerCase()] || {
                        label: platform.charAt(0).toUpperCase() + platform.slice(1),
                        svg: '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/></svg>'
                    };

                    const a = document.createElement('a');
                    a.href = url;
                    a.target = '_blank';
                    a.rel = 'noopener noreferrer';
                    a.className = 'modal-siswa__social-btn';
                    a.innerHTML = meta.svg + '<span>' + meta.label + '</span>';
                    modalSosmed.appendChild(a);
                }
            }

            if (!hasSosmed) {
                const emptyMsg = document.createElement('span');
                emptyMsg.style.fontSize = '12px';
                emptyMsg.style.color = 'var(--muted)';
                emptyMsg.textContent = 'Tidak ada tautan media sosial';
                modalSosmed.appendChild(emptyMsg);
            }

            // Show modal - NO ANIMATION, just show
            gsap.set(modalSiswa, { clearProps: 'opacity' });
            if (typeof modalSiswa.showModal === 'function') {
                modalSiswa.showModal();
            } else {
                modalSiswa.setAttribute('open', '');
            }
        }

        function closeModalSiswa() {
            if (!prefersReducedMotion) {
                gsap.to(modalSiswa, {
                    opacity: 0,
                    duration: 0.3,
                    ease: 'power2.in',
                    force3D: true,
                    onComplete: function() {
                        if (typeof modalSiswa.close === 'function') {
                            modalSiswa.close();
                        } else {
                            modalSiswa.removeAttribute('open');
                        }
                    }
                });
            } else {
                if (typeof modalSiswa.close === 'function') {
                    modalSiswa.close();
                } else {
                    modalSiswa.removeAttribute('open');
                }
            }
        }

        // Attach click handlers to member cards and footer creator buttons
        function triggerDetail(element) {
            const dataRaw = element.getAttribute('data-detail');
            if (dataRaw) {
                try {
                    // Decode HTML entities
                    const textarea = document.createElement('textarea');
                    textarea.innerHTML = dataRaw;
                    const decoded = textarea.value;

                    const data = JSON.parse(decoded);
                    openModalSiswa(data);
                } catch (e) {
                    console.error('Gagal parsing data detail:', e, 'Raw:', dataRaw);
                }
            }
        }

        document.querySelectorAll('.member-card, .creator[data-detail]').forEach(function (card) {
            card.addEventListener('click', function () {
                triggerDetail(card);
            });
        });

        // Kartu anggota memakai role="button", jadi keyboard perlu penanganan manual.
        // .creator adalah <button> native sehingga Enter/Space sudah ditangani browser.
        document.querySelectorAll('.member-card').forEach(function (card) {
            card.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    triggerDetail(card);
                }
            });
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', closeModalSiswa);
        }

        modalSiswa.addEventListener('click', function (event) {
            if (event.target === modalSiswa) {
                closeModalSiswa();
            }
        });
    }
});
