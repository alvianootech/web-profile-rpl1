<?php
$pageTitle  = 'Anggota — XII RPL 1';
$activePage = 'anggota';
$kelasFile  = __DIR__ . '/data/kelas.php';
$siswaFile  = __DIR__ . '/data/siswa.php';
$kelas      = is_file($kelasFile) ? require $kelasFile : [];
$siswa      = is_file($siswaFile) ? require $siswaFile : [];
require_once __DIR__ . '/includes/public-data.php';
$kelas      = rpl_public_profile($kelas);
$siswa      = rpl_public_siswa($siswa);

require __DIR__ . '/includes/header.php';
?>

<section class="page-head page-head--split">
    <div>
        <p class="eyebrow">Anggota kelas</p>
        <h1>Kenalan dengan kami</h1>
        <p class="lead">Cari nama atau jabatan di kolom pencarian.</p>
    </div>
    <span class="count-pill">
        <?= count($siswa) ?> siswa
    </span>
</section>

<section class="section">
    <div class="section-head section-head--split">
        <div>
            <p class="eyebrow">Daftar siswa</p>
            <h2>Anggota <?= htmlspecialchars($kelas['nama'] ?? 'XII RPL 1', ENT_QUOTES, 'UTF-8') ?></h2>
        </div>
        <div class="search-field">
            <label for="search-anggota">Cari anggota</label>
            <input type="search" id="search-anggota" placeholder="Nama atau jabatan"
                   autocomplete="off">
        </div>
    </div>

    <p class="search-status" id="search-status" role="status" aria-live="polite"></p>

    <?php if (empty($siswa)): ?>
        <p class="placeholder">Belum ada data anggota.</p>
    <?php else: ?>
    <ul class="member-grid">
        <?php foreach ($siswa as $anggota): ?>
            <?php
            $nama     = (string) ($anggota['nama'] ?? '');
            $jabatan  = (string) ($anggota['jabatan'] ?? 'Anggota');
            $desc     = (string) ($anggota['deskripsi_singkat'] ?? '');
            $tentang  = (string) ($anggota['tentang_saya'] ?? '');
            $fotoUrl  = rpl_public_photo_valid($anggota['foto'] ?? '');
            $initials = rpl_initials($nama);
            ?>
            <li data-search="<?= htmlspecialchars(
                $nama . ' ' . $jabatan . ' ' . $desc,
                ENT_QUOTES,
                'UTF-8'
            ) ?>">
                <article class="member-card"
                         tabindex="0"
                         role="button"
                         aria-haspopup="dialog"
                         aria-label="Lihat profil <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>"
                         data-detail="<?= htmlspecialchars(json_encode([
                             'nama'         => $nama,
                             'jabatan'      => $jabatan,
                             'tentang_saya' => $tentang !== '' ? $tentang : $desc,
                             'foto'         => $fotoUrl,
                             'initials'     => $initials,
                             'sosmed'       => $anggota['sosmed'] ?? [],
                         ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP), ENT_QUOTES, 'UTF-8') ?>">
                    <div class="member-card__photo<?= $fotoUrl === '' ? ' member-card__photo--empty' : '' ?>">
                        <?php if ($fotoUrl !== ''): ?>
                            <img src="<?= htmlspecialchars($fotoUrl, ENT_QUOTES, 'UTF-8') ?>"
                                 alt="Foto <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>"
                                 loading="lazy">
                            <span class="member-card__initials" aria-hidden="true">
                                <?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        <?php else: ?>
                            <span class="member-card__avatar" aria-hidden="true">
                                <?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="member-card__body">
                        <h2><?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?></h2>
                        <p class="member-card__role"><?= htmlspecialchars($jabatan, ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="member-card__desc"><?= htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') ?></p>
                        <span class="member-card__more">
                            Lihat selengkapnya
                            <svg class="icon icon--arrow" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                        </span>
                    </div>
                </article>
            </li>
        <?php endforeach; ?>
    </ul>

    <p class="placeholder search-empty" id="search-empty" hidden>Tidak ada anggota yang cocok.</p>
    <?php endif; ?>
</section>

<!-- Modal Dialog Detail Siswa -->
<dialog class="modal-siswa" id="modal-siswa" aria-labelledby="modal-siswa-nama">
    <div class="modal-siswa__backdrop-close" aria-hidden="true"></div>
    <div class="modal-siswa__dialog">
        <button type="button" class="modal-siswa__close" id="modal-siswa-close" aria-label="Tutup detail siswa">
            <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
                <path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </button>

        <div class="modal-siswa__content">
            <!-- Sisi Kiri: Foto & Medsos -->
            <div class="modal-siswa__side">
                <div class="modal-siswa__photo-wrap">
                    <img id="modal-siswa-foto" src="" alt="" class="modal-siswa__photo">
                    <span id="modal-siswa-initials" class="modal-siswa__initials" aria-hidden="true"></span>
                </div>
                <div class="modal-siswa__socials-section">
                    <h3 class="modal-siswa__socials-title">Media Sosial</h3>
                    <div class="modal-siswa__socials" id="modal-siswa-sosmed">
                        <!-- Diisi via JavaScript -->
                    </div>
                </div>
            </div>

            <!-- Sisi Kanan: Nama, Jabatan & Tentang Saya -->
            <div class="modal-siswa__main">
                <div class="modal-siswa__header">
                    <span class="modal-siswa__role" id="modal-siswa-jabatan"></span>
                    <h2 class="modal-siswa__name" id="modal-siswa-nama"></h2>
                </div>

                <div class="modal-siswa__bio">
                    <h3 class="modal-siswa__bio-title">Tentang Saya</h3>
                    <p class="modal-siswa__bio-text" id="modal-siswa-tentang"></p>
                </div>
            </div>
        </div>
    </div>
</dialog>

<?php require __DIR__ . '/includes/footer.php'; ?>
