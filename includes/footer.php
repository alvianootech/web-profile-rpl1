<?php
require_once __DIR__ . '/public-data.php';

if (!isset($kelas) || !is_array($kelas)) {
    $kelasFile = __DIR__ . '/../data/kelas.php';
    $kelas = is_file($kelasFile) ? require $kelasFile : [];
    $kelas = rpl_public_profile($kelas);
}
if (!isset($siswa) || !is_array($siswa)) {
    $siswaFile = __DIR__ . '/../data/siswa.php';
    $siswa = is_file($siswaFile) ? require $siswaFile : [];
    $siswa = rpl_public_siswa($siswa);
}

$pembuat = $kelas['pembuat'] ?? [];

if (function_exists('rpl_public_pembuat')) {
    $dbPembuat = rpl_public_pembuat();
    if (!empty($dbPembuat)) {
        $pembuat = $dbPembuat;
    }
}

if (isset($pembuat['nama'])) {
    $pembuat = [$pembuat];
}

if (!is_array($pembuat) || $pembuat === []) {
    $pembuat = [
        ['nama' => 'Nama Pembuat 1', 'peran' => 'Pengembang 1', 'foto' => ''],
    ];
}

$footerLinks = [
    'index.php'   => 'Beranda',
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
                    <span class="footer-socials__title">Kontak &amp; Sosial Media</span>
                    <ul class="footer-socials__list" aria-label="Kontak dan media sosial kelas">
                        <?php foreach ($kelas['sosmed'] as $key => $info): ?>
                            <?php
                            $platform = strtolower((string) ($info['platform'] ?? (is_string($key) ? $key : 'lainnya')));
                            $url      = trim((string) ($info['url'] ?? ''));
                            $label    = (string) ($info['label'] ?? $platform);
                            $handle   = (string) ($info['handle'] ?? $label);
                            if ($url === '') {
                                continue;
                            }
                            $isExternal = str_starts_with($url, 'http://') || str_starts_with($url, 'https://');
                            ?>
                            <li>
                                <a class="footer-socials__link"
                                   href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>"
                                   <?= $isExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                                   aria-label="<?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($kelas['nama'] ?? 'XII RPL 1', ENT_QUOTES, 'UTF-8') ?>">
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
                                    <?php elseif ($platform === 'email'): ?>
                                        <svg class="footer-socials__icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                        </svg>
                                    <?php elseif ($platform === 'whatsapp'): ?>
                                        <svg class="footer-socials__icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                                        </svg>
                                    <?php else: ?>
                                        <svg class="footer-socials__icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10"/>
                                            <line x1="2" y1="12" x2="22" y2="12"/>
                                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                                        </svg>
                                    <?php endif; ?>
                                    <span><?= htmlspecialchars($handle, ENT_QUOTES, 'UTF-8') ?></span>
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
            <h2 class="footer-heading">Pembuat</h2>
            <div class="creator-list">
                <?php foreach ($pembuat as $orang): ?>
                    <?php
                    $dataSiswa = function_exists('rpl_find_siswa') ? rpl_find_siswa($orang['nama'] ?? '', $siswa) : null;
                    $nama      = $dataSiswa['nama'] ?? ($orang['nama'] ?? 'Nama Pembuat');
                    $fotoRaw   = ($orang['foto'] ?? '') !== '' ? $orang['foto'] : ($dataSiswa['foto'] ?? '');
                    $foto      = rpl_public_photo_valid($fotoRaw);
                    $peran     = ($orang['peran'] ?? '') !== '' ? $orang['peran'] : 'Pengembang';
                    $avatar    = function_exists('rpl_initials') ? rpl_initials($nama) : substr($nama, 0, 2);
                    ?>
                    <div class="creator">
                        <?php if ($foto !== ''): ?>
                            <img class="creator-avatar creator-avatar--photo"
                                 src="<?= htmlspecialchars($foto, ENT_QUOTES, 'UTF-8') ?>"
                                 alt="Foto <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>">
                        <?php else: ?>
                            <div class="creator-avatar" aria-hidden="true">
                                <?= htmlspecialchars($avatar, ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>
                        <div>
                            <p class="creator-name"><?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?></p>
                            <p class="creator-role"><?= htmlspecialchars($peran, ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
