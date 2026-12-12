<?php
$pageTitle  = 'Tentang - XII RPL 1';
$activePage = 'tentang';
$kelasFile  = __DIR__ . '/data/kelas.php';
$siswaFile  = __DIR__ . '/data/siswa.php';
$kelas      = is_file($kelasFile) ? require $kelasFile : [];
$siswa      = is_file($siswaFile) ? require $siswaFile : [];
require __DIR__ . '/includes/public-data.php';
$kelas      = rpl_public_profile($kelas);
$siswa      = rpl_public_siswa($siswa);
$kelas += ['deskripsi' => '', 'hero_foto' => '', 'perjalanan' => []];
$kelas['wali_kelas'] = array_merge(['nama' => '', 'peran' => 'Wali Kelas', 'foto' => '', 'keterangan' => ''], $kelas['wali_kelas'] ?? []);

require __DIR__ . '/includes/header.php';
?>

<section class="page-head page-head--split">
    <div>
        <p class="eyebrow">Tentang kelas</p>
        <h1>Cerita XII RPL 1</h1>
        <p class="lead"><?= htmlspecialchars($kelas['deskripsi'], ENT_QUOTES, 'UTF-8') ?></p>
    </div>
    <img class="page-head__art"
         src="<?= htmlspecialchars($kelas['hero_foto'], ENT_QUOTES, 'UTF-8') ?>"
         alt="Foto suasana kelas XII RPL 1">
</section>

<section class="section">
    <div class="section-head">
        <p class="eyebrow">Pengajar</p>
        <h2>Wali kelas</h2>
    </div>

    <article class="teacher-card">
        <?php if (!empty($kelas['wali_kelas']['foto'])): ?>
        <img src="<?= htmlspecialchars($kelas['wali_kelas']['foto'], ENT_QUOTES, 'UTF-8') ?>"
             alt="Foto wali kelas XII RPL 1">
        <?php endif; ?>
        <div>
            <h3><?= htmlspecialchars($kelas['wali_kelas']['nama'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p class="teacher-card__role"><?= htmlspecialchars($kelas['wali_kelas']['peran'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><?= htmlspecialchars($kelas['wali_kelas']['keterangan'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    </article>
</section>

<section class="section">
    <div class="section-head">
        <p class="eyebrow">Kelola kelas</p>
        <h2>Pengurus kelas</h2>
    </div>

    <ul class="pengurus-grid">
        <?php foreach ($kelas['pengurus'] ?? [] as $pengurus): ?>
            <?php
            $fotoUrl = $pengurus['foto'] ?? '';
            if (empty($fotoUrl)) {
                $dataSiswa = rpl_find_siswa($pengurus['nama'] ?? '', $siswa);
                $fotoUrl = $dataSiswa['foto'] ?? '';
            }
            ?>
            <li>
                <article class="person-card">
                    <?php if (!empty($fotoUrl) && file_exists(__DIR__ . '/' . $fotoUrl)): ?>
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
</section>

<section class="section">
    <div class="section-head">
        <p class="eyebrow">Perjalanan</p>
        <h2>Jejak kelas</h2>
    </div>

    <ol class="timeline">
        <?php foreach ($kelas['perjalanan'] as $langkah): ?>
            <li class="timeline__item">
                <span class="timeline__year"><?= htmlspecialchars($langkah['tahun'], ENT_QUOTES, 'UTF-8') ?></span>
                <div>
                    <h3><?= htmlspecialchars($langkah['judul'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($langkah['deskripsi'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </li>
        <?php endforeach; ?>
    </ol>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
