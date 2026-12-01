<?php
$pageTitle  = 'Tentang — XII RPL 1';
$activePage = 'tentang';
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
        <p class="eyebrow">Tentang kelas</p>
        <h1>Cerita <?= htmlspecialchars($kelas['nama'] ?? 'XII RPL 1', ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="lead"><?= htmlspecialchars($kelas['deskripsi'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
    </div>
    <?php $heroFoto = rpl_public_photo_valid($kelas['hero_foto'] ?? ''); ?>
    <?php if ($heroFoto !== ''): ?>
    <img class="page-head__art"
         src="<?= htmlspecialchars($heroFoto, ENT_QUOTES, 'UTF-8') ?>"
         alt="Foto suasana kelas <?= htmlspecialchars($kelas['nama'] ?? 'XII RPL 1', ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
</section>

<section class="section">
    <div class="section-head">
        <p class="eyebrow">Pengajar</p>
        <h2>Wali kelas</h2>
    </div>

    <?php $waliFoto = rpl_public_photo_valid($kelas['wali_kelas']['foto'] ?? ''); ?>
    <article class="teacher-card">
        <?php if ($waliFoto !== ''): ?>
        <img src="<?= htmlspecialchars($waliFoto, ENT_QUOTES, 'UTF-8') ?>"
             alt="Foto wali kelas <?= htmlspecialchars($kelas['nama'] ?? 'XII RPL 1', ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>
        <div>
            <h3><?= htmlspecialchars($kelas['wali_kelas']['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?></h3>
            <p class="teacher-card__role"><?= htmlspecialchars($kelas['wali_kelas']['peran'] ?? 'Wali Kelas', ENT_QUOTES, 'UTF-8') ?></p>
            <p><?= htmlspecialchars($kelas['wali_kelas']['keterangan'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    </article>
</section>

<section class="section">
    <div class="section-head">
        <p class="eyebrow">Kelola kelas</p>
        <h2>Pengurus kelas</h2>
    </div>

    <?php if (empty($kelas['pengurus'])): ?>
        <p class="placeholder">Belum ada data pengurus kelas.</p>
    <?php else: ?>
    <ul class="pengurus-grid">
        <?php foreach ($kelas['pengurus'] as $pengurus): ?>
            <?php
            $fotoUrl = rpl_public_photo_valid($pengurus['foto'] ?? '');
            if ($fotoUrl === '') {
                $dataSiswa = rpl_find_siswa($pengurus['nama'] ?? '', $siswa);
                $fotoUrl = rpl_public_photo_valid($dataSiswa['foto'] ?? '');
            }
            ?>
            <li>
                <article class="person-card">
                    <?php if ($fotoUrl !== ''): ?>
                        <img class="person-card__avatar person-card__avatar--photo"
                             src="<?= htmlspecialchars($fotoUrl, ENT_QUOTES, 'UTF-8') ?>"
                             alt="Foto <?= htmlspecialchars($pengurus['nama'], ENT_QUOTES, 'UTF-8') ?>">
                    <?php else: ?>
                        <span class="person-card__avatar" aria-hidden="true">
                            <?= htmlspecialchars(rpl_initials($pengurus['nama']), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    <?php endif; ?>
                    <div>
                        <h3><?= htmlspecialchars($pengurus['nama'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars($pengurus['jabatan'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                </article>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php endif; ?>
</section>

<section class="section">
    <div class="section-head">
        <p class="eyebrow">Perjalanan</p>
        <h2>Jejak kelas</h2>
    </div>

    <?php if (empty($kelas['perjalanan'])): ?>
        <p class="placeholder">Belum ada catatan perjalanan kelas.</p>
    <?php else: ?>
    <ol class="timeline">
        <?php foreach ($kelas['perjalanan'] as $langkah): ?>
            <li class="timeline__item">
                <span class="timeline__year"><?= htmlspecialchars($langkah['tahun'], ENT_QUOTES, 'UTF-8') ?></span>
                <div>
                    <h3><?= htmlspecialchars($langkah['judul'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($langkah['deskripsi'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </li>
        <?php endforeach; ?>
    </ol>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
