<?php
$pageTitle  = 'Anggota - XII RPL 1';
$activePage = 'anggota';
$kelasFile  = __DIR__ . '/data/kelas.php';
$siswaFile  = __DIR__ . '/data/siswa.php';
$kelas      = is_file($kelasFile) ? require $kelasFile : [];
$siswa      = is_file($siswaFile) ? require $siswaFile : [];
require __DIR__ . '/includes/public-data.php';
$kelas = rpl_public_profile($kelas);
$siswa = rpl_public_siswa($siswa);
$kelas['statistik']['siswa'] = count($siswa);

require __DIR__ . '/includes/header.php';
?>

<section class="page-head page-head--split">
    <div>
        <p class="eyebrow">Anggota kelas</p>
        <h1>Kenalan dengan kami</h1>
        <p class="lead">Cari nama atau jabatan di kolom pencarian.</p>
    </div>
    <span class="count-pill">
        <?= (int) ($kelas['statistik']['siswa'] ?? 0) ?> siswa
    </span>
</section>

<section class="section">
    <div class="section-head section-head--split">
        <div>
            <p class="eyebrow">Daftar siswa</p>
            <h2>Anggota XII RPL 1</h2>
        </div>
        <div class="search-field">
            <label for="search-anggota">Cari anggota</label>
            <input type="search" id="search-anggota" placeholder="Nama atau jabatan"
                   autocomplete="off">
        </div>
    </div>

    <p class="search-status" id="search-status" role="status" aria-live="polite"></p>

    <ul class="member-grid">
        <?php foreach ($siswa as $anggota): ?>
            <li data-search="<?= htmlspecialchars(
                $anggota['nama'] . ' ' . $anggota['jabatan'] . ' ' . $anggota['deskripsi_singkat'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>">
                <article class="member-card"
                         tabindex="0"
                         role="button"
                         aria-haspopup="dialog"
                         aria-label="Lihat profil <?= htmlspecialchars($anggota['nama'], ENT_QUOTES, 'UTF-8') ?>"
                         data-detail="<?= htmlspecialchars(json_encode([
                             'nama'         => $anggota['nama'],
                             'jabatan'      => $anggota['jabatan'],
                             'tentang_saya' => $anggota['tentang_saya'] ?? $anggota['deskripsi_singkat'],
                             'foto'         => $anggota['foto'],
                             'initials'     => rpl_initials($anggota['nama']),
                             'sosmed'       => $anggota['sosmed'] ?? [],
                         ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP), ENT_QUOTES, 'UTF-8') ?>">
                    <div class="member-card__photo">
                        <img src="<?= htmlspecialchars($anggota['foto'], ENT_QUOTES, 'UTF-8') ?>"
                             alt="Foto <?= htmlspecialchars($anggota['nama'], ENT_QUOTES, 'UTF-8') ?>"
                             loading="lazy">
                        <span class="member-card__initials" aria-hidden="true">
                            <?= htmlspecialchars(rpl_initials($anggota['nama']), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>
                    <div class="member-card__body">
                        <h2><?= htmlspecialchars($anggota['nama'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p class="member-card__role"><?= htmlspecialchars($anggota['jabatan'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="member-card__desc"><?= htmlspecialchars($anggota['deskripsi_singkat'], ENT_QUOTES, 'UTF-8') ?></p>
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
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
