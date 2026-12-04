<?php
// Safe database content loader. Static PHP data remains the fallback.
function rpl_public_db(): ?PDO
{
    static $pdo = false;
    if ($pdo !== false) {
        return $pdo;
    }

    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $name = getenv('DB_NAME') ?: 'web_profile_rpl1';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: '';
    $port = getenv('DB_PORT') ?: '3306';

    try {
        $pdo = new PDO(
            "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
            $user,
            $pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    } catch (Throwable $exception) {
        $pdo = null;
    }

    return $pdo;
}

function rpl_public_settings(): ?array
{
    static $cache = false;
    if ($cache !== false) {
        return $cache;
    }

    $cache = null;
    $pdo = rpl_public_db();
    if (!$pdo) {
        return null;
    }

    try {
        $map = [];
        foreach ($pdo->query('SELECT k, v FROM settings')->fetchAll() as $row) {
            $map[$row['k']] = $row['v'] ?? '';
        }
        // Konten dianggap dikelola admin hanya setelah data awal dimasukkan.
        $cache = !empty($map['seeded']) ? $map : null;
    } catch (Throwable $exception) {
        $cache = null;
    }

    return $cache;
}

function rpl_public_rows(string $sql): array
{
    $pdo = rpl_public_db();
    if (!$pdo) {
        return [];
    }
    try {
        return $pdo->query($sql)->fetchAll();
    } catch (Throwable $exception) {
        return [];
    }
}

function rpl_public_profile(array $fallback): array
{
    $pdo = rpl_public_db();
    if (!$pdo) {
        return $fallback;
    }

    try {
        $row = $pdo->query('SELECT * FROM profile WHERE id = 1')->fetch();
        if ($row) {
            $fallback['nama'] = $row['display_name'] ?: $fallback['nama'];
            $fallback['deskripsi'] = $row['about'] ?: $fallback['deskripsi'];
            $fallback['hero_lead'] = $row['hero_desc'] ?: $fallback['hero_lead'];
            if (!empty($row['photo'])) {
                $fallback['hero_foto'] = $row['photo'];
            }
            $fallback['profile_full_name'] = $row['full_name'] ?? '';
            $fallback['profile_role'] = $row['role'] ?? '';
            $fallback['profile_tagline'] = $row['tagline'] ?? '';
            $fallback['profile_photo'] = $row['photo'] ?? '';
        }
    } catch (Throwable $exception) {
        // Static fallback is intentional.
    }

    $pembuat = rpl_public_pembuat();
    if (!empty($pembuat)) {
        $fallback['pembuat'] = $pembuat;
    }

    $s = rpl_public_settings();
    if ($s === null) {
        return $fallback;
    }

    if (($s['sekolah'] ?? '') !== '') {
        $fallback['sekolah'] = $s['sekolah'];
    }
    if (($s['angkatan'] ?? '') !== '') {
        $fallback['angkatan'] = $s['angkatan'];
    }

    $fallback['wali_kelas'] = [
        'nama'       => $s['wali_nama'] ?? '',
        'peran'      => ($s['wali_peran'] ?? '') !== '' ? $s['wali_peran'] : 'Wali Kelas',
        'foto'       => $s['wali_foto'] ?? '',
        'keterangan' => $s['wali_keterangan'] ?? '',
    ];

    $jumlahSiswa = rpl_public_rows('SELECT COUNT(*) AS n FROM siswa');
    $fallback['statistik'] = [
        'siswa'    => (int) ($jumlahSiswa[0]['n'] ?? 0),
        'guru'     => (int) ($s['stat_guru'] ?? 0),
        'kegiatan' => (int) ($s['stat_kegiatan'] ?? 0),
    ];

    $fallback['pengurus']   = rpl_public_rows('SELECT nama, jabatan FROM pengurus ORDER BY sort_order, id');
    $fallback['perjalanan'] = rpl_public_rows('SELECT tahun, judul, deskripsi FROM perjalanan ORDER BY sort_order, id');
    $fallback['galeri']     = rpl_public_rows('SELECT kategori, judul, foto FROM galeri ORDER BY sort_order, id');

    return $fallback;
}

function rpl_public_siswa(array $fallback): array
{
    $rows = rpl_public_rows('SELECT nama, jabatan, deskripsi_singkat, tentang_saya, foto, sosmed FROM siswa ORDER BY sort_order, id');
    if (rpl_public_settings() === null && $rows === []) {
        return $fallback;
    }

    foreach ($rows as &$row) {
        if (!empty($row['sosmed'])) {
            $row['sosmed'] = json_decode($row['sosmed'], true) ?: [];
        }
    }
    return $rows;
}

function rpl_public_projects(): array
{
    $pdo = rpl_public_db();
    if (!$pdo) {
        return [];
    }
    try {
        return $pdo->query("SELECT * FROM projects WHERE status = 'published' ORDER BY featured DESC, id DESC")->fetchAll();
    } catch (Throwable $exception) {
        return [];
    }
}

function rpl_public_skills(): array
{
    $pdo = rpl_public_db();
    if (!$pdo) {
        return [];
    }
    try {
        return $pdo->query('SELECT * FROM skills ORDER BY category, sort_order, id')->fetchAll();
    } catch (Throwable $exception) {
        return [];
    }
}

function rpl_public_contacts(): array
{
    $pdo = rpl_public_db();
    if (!$pdo) {
        return [];
    }
    try {
        return $pdo->query('SELECT * FROM contacts ORDER BY sort_order, id')->fetchAll();
    } catch (Throwable $exception) {
        return [];
    }
}

function rpl_public_pembuat(): array
{
    $pdo = rpl_public_db();
    if (!$pdo) {
        return [];
    }
    try {
        return $pdo->query('SELECT nama, peran, foto FROM pembuat ORDER BY sort_order, id')->fetchAll();
    } catch (Throwable $exception) {
        return [];
    }
}
