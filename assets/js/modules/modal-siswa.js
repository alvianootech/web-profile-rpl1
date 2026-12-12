import { prefersReducedMotion, getGsap } from './utils.js';

const ICON_MAP = {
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

export function initModalSiswa() {
    const modalSiswa = document.getElementById('modal-siswa');
    if (!modalSiswa) return;

    const modalFoto = document.getElementById('modal-siswa-foto');
    const modalInitials = document.getElementById('modal-siswa-initials');
    const modalNama = document.getElementById('modal-siswa-nama');
    const modalJabatan = document.getElementById('modal-siswa-jabatan');
    const modalTentang = document.getElementById('modal-siswa-tentang');
    const modalSosmed = document.getElementById('modal-siswa-sosmed');
    const closeBtn = document.getElementById('modal-siswa-close');

    function closeDialogNative() {
        if (typeof modalSiswa.close === 'function') {
            modalSiswa.close();
        } else {
            modalSiswa.removeAttribute('open');
        }
    }

    function openModalSiswa(data) {
        if (!data) return;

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

        modalNama.textContent = data.nama || '';
        modalJabatan.textContent = data.jabatan || 'Anggota';
        modalTentang.textContent = data.tentang_saya || data.deskripsi_singkat || 'Belum ada biodata singkat.';

        modalSosmed.innerHTML = '';
        const sosmed = data.sosmed || {};
        let hasSosmed = false;

        for (const [platform, url] of Object.entries(sosmed)) {
            if (url && url.trim() !== '') {
                hasSosmed = true;
                const meta = ICON_MAP[platform.toLowerCase()] || {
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

        const gsap = getGsap();
        if (gsap) {
            gsap.set(modalSiswa, { clearProps: 'opacity' });
        } else {
            modalSiswa.style.opacity = '';
        }

        if (typeof modalSiswa.showModal === 'function') {
            modalSiswa.showModal();
        } else {
            modalSiswa.setAttribute('open', '');
        }
    }

    function closeModalSiswa() {
        const gsap = !prefersReducedMotion ? getGsap() : null;
        if (gsap) {
            gsap.to(modalSiswa, {
                opacity: 0,
                duration: 0.3,
                ease: 'power2.in',
                force3D: true,
                onComplete: closeDialogNative
            });
        } else {
            closeDialogNative();
        }
    }

    function triggerDetail(element) {
        const dataRaw = element.getAttribute('data-detail');
        if (!dataRaw) return;

        try {
            const textarea = document.createElement('textarea');
            textarea.innerHTML = dataRaw;
            const decoded = textarea.value;
            const data = JSON.parse(decoded);
            openModalSiswa(data);
        } catch (e) {
            console.error('Gagal parsing data detail:', e, 'Raw:', dataRaw);
        }
    }

    document.querySelectorAll('.member-card, .creator[data-detail]').forEach(function (card) {
        card.addEventListener('click', function () {
            triggerDetail(card);
        });
    });

    // Kartu anggota memakai role="button", jadi keyboard perlu penanganan manual.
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
