<?php
if (!isset($kelas)) {
    $kelasFile = __DIR__ . '/../data/kelas.php';
    $kelas = is_file($kelasFile) ? require $kelasFile : [];
}
if (!isset($siswa)) {
    $siswaFile = __DIR__ . '/../data/siswa.php';
    $siswa = is_file($siswaFile) ? require $siswaFile : [];
}

$pembuatRows = $kelas['pembuat'] ?? [];
$pembuat = is_array($pembuatRows) && isset($pembuatRows[0]) && is_array($pembuatRows[0])
    ? $pembuatRows[0]
    : (is_array($pembuatRows) ? $pembuatRows : []);
$creatorName = trim((string) ($pembuat['nama'] ?? 'Nama Pembuat'));
$creatorRole = trim((string) ($pembuat['peran'] ?? 'Peran'));
$initials = rpl_initials($creatorName);

$footerLinks = [
    'index.php'  => 'Beranda',
    'tentang.php' => 'Tentang',
    'anggota.php' => 'Anggota',
    'galeri.php'  => 'Galeri',
];
?>
</main>

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-copyright">
            <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($kelas['nama'] ?? 'XII RPL 1', ENT_QUOTES, 'UTF-8') ?></p>
            <p><?= htmlspecialchars($kelas['sekolah'] ?? 'SMK Negeri 1 Pacitan', ENT_QUOTES, 'UTF-8') ?></p>

            <?php if (!empty($kelas['sosmed'])): ?>
                <div class="footer-socials">
                    <span class="footer-socials__title">Sosial Media</span>
                    <ul class="footer-socials__list" aria-label="Media sosial kelas">
                        <?php foreach ($kelas['sosmed'] as $platform => $info): ?>
                            <li>
                                <a class="footer-socials__link"
                                   href="<?= htmlspecialchars($info['url'], ENT_QUOTES, 'UTF-8') ?>"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="<?= htmlspecialchars($info['label'], ENT_QUOTES, 'UTF-8') ?> XII RPL 1">
                                    <?php if ($platform === 'instagram'): ?>
                                        <svg class="footer-socials__icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                                        </svg>
                                    <?php elseif ($platform === 'tiktok'): ?>
                                        <svg class="footer-socials__icon" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">
                                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.29 0 .58.04.86.12V9.42a6.34 6.34 0 0 0-.86-.06 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.41a8.27 8.27 0 0 0 4.77 1.72V6.69z"/>
                                        </svg>
                                    <?php endif; ?>
                                    <span><?= htmlspecialchars($info['handle'] ?? $info['label'], ENT_QUOTES, 'UTF-8') ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>

        <nav class="footer-column" aria-label="Navigasi footer">
            <h2 class="footer-heading">Navigasi</h2>
            <ul class="footer-links">
                <?php foreach ($footerLinks as $href => $label): ?>
                    <li>
                        <a href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="footer-column footer-creator">
            <h2 class="footer-heading">Created by</h2>
            <div class="creator">
                <div class="creator-avatar" aria-hidden="true">
                    <?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?>
                </div>
                <div>
                    <p class="creator-name"><?= htmlspecialchars($creatorName, ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="creator-role"><?= htmlspecialchars($creatorRole, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>
