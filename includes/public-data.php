<?php
// Safe database content loader. Static PHP data remains the fallback when DB is unavailable.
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

function rpl_public_defaults(): array
{
    return [
        'nama'       => 'XII RPL 1',
        'sekolah'    => 'SMK Negeri 1 Pacitan',
        'angkatan'   => '2024',
        'hero_lead'  => '',
        'hero_foto'  => 'assets/images/hero/contoh-foto-hero.jpg',
        'deskripsi'  => '',
        'wali_kelas' => [
            'nama'       => '',
            'peran'      => 'Wali Kelas',
            'foto'       => '',
            'keterangan' => '',
        ],
        'statistik'  => [
            'siswa'    => 0,
            'guru'     => 1,
            'kegiatan' => 0,
        ],
        'pengurus'   => [],
        'perjalanan' => [],
        'galeri'     => [],
        'contacts'   => [],
        'sosmed'     => [],
        'pembuat'    => [],
    ];
}

function rpl_public_photo_valid(?string $path): string
{
    $path = trim((string) $path);
    if ($path === '') {
        return '';
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    $clean = ltrim($path, '/');
    return is_file(dirname(__DIR__) . '/' . $clean) ? $clean : '';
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
        $cache = $map;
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

function rpl_public_profile(array $fallback = []): array
{
    $fallback = array_replace_recursive(rpl_public_defaults(), $fallback);

    $pdo = rpl_public_db();
    if (!$pdo) {
        return $fallback;
    }

    try {
        $row = $pdo->query('SELECT * FROM profile WHERE id = 1')->fetch();
        if ($row) {
            $fallback['nama']              = $row['display_name'] ?: $fallback['nama'];
            $fallback['deskripsi']         = $row['about'] ?: $fallback['deskripsi'];
            $fallback['hero_lead']         = $row['hero_desc'] ?: $fallback['hero_lead'];
            if (!empty($row['photo'])) {
                $fallback['hero_foto'] = $row['photo'];
            }
            $fallback['profile_full_name'] = $row['full_name'] ?? '';
            $fallback['profile_role']      = $row['role'] ?? '';
            $fallback['profile_tagline']   = $row['tagline'] ?? '';
            $fallback['profile_photo']     = $row['photo'] ?? '';
        }
    } catch (Throwable $exception) {
        // Static fallback is intentional.
    }

    $s = rpl_public_settings();
    if ($s !== null) {
        if (($s['sekolah'] ?? '') !== '') {
            $fallback['sekolah'] = $s['sekolah'];
        }
        if (($s['angkatan'] ?? '') !== '') {
            $fallback['angkatan'] = $s['angkatan'];
        }

        if (isset($s['wali_nama']) || isset($s['wali_peran']) || isset($s['wali_foto']) || isset($s['wali_keterangan'])) {
            $fallback['wali_kelas'] = [
                'nama'       => $s['wali_nama'] ?? '',
                'peran'      => ($s['wali_peran'] ?? '') !== '' ? $s['wali_peran'] : 'Wali Kelas',
                'foto'       => $s['wali_foto'] ?? '',
                'keterangan' => $s['wali_keterangan'] ?? '',
            ];
        }

        $fallback['statistik']['guru']     = (int) ($s['stat_guru'] ?? $fallback['statistik']['guru']);
        $fallback['statistik']['kegiatan'] = (int) ($s['stat_kegiatan'] ?? $fallback['statistik']['kegiatan']);
    }

    try {
        $fallback['statistik']['siswa'] = (int) $pdo->query('SELECT COUNT(*) FROM siswa')->fetchColumn();
    } catch (Throwable $exception) {
        // Keep fallback count if table missing.
    }

    try {
        $fallback['pengurus'] = $pdo->query('SELECT nama, jabatan FROM pengurus ORDER BY sort_order, id')->fetchAll();
    } catch (Throwable $exception) {
    }

    try {
        $fallback['perjalanan'] = $pdo->query('SELECT tahun, judul, deskripsi FROM perjalanan ORDER BY sort_order, id')->fetchAll();
    } catch (Throwable $exception) {
    }

    try {
        $fallback['galeri'] = $pdo->query('SELECT kategori, judul, foto FROM galeri ORDER BY sort_order, id')->fetchAll();
    } catch (Throwable $exception) {
    }

    $contacts = rpl_public_contacts();
    $fallback['contacts'] = $contacts;
    if (!empty($contacts)) {
        $sosmed = [];
        foreach ($contacts as $c) {
            $key = strtolower(trim($c['platform'] ?? 'lainnya'));
            $url = trim((string) ($c['url'] ?? $c['value'] ?? ''));
            if ($key === 'email' && $url !== '' && !str_contains($url, ':')) {
                $url = 'mailto:' . $url;
            }
            $sosmed[] = [
                'platform' => $key,
                'label'    => $c['label'] ?: ($c['platform'] ?? 'Kontak'),
                'handle'   => $c['label'] ?: ($c['value'] ?? ''),
                'url'      => $url,
            ];
        }
        $fallback['sosmed'] = $sosmed;
    }

    $pembuat = rpl_public_pembuat();
    if (!empty($pembuat)) {
        $fallback['pembuat'] = $pembuat;
    }

    return $fallback;
}

function rpl_public_siswa(array $fallback = []): array
{
    $pdo = rpl_public_db();
    if (!$pdo) {
        return $fallback;
    }

    try {
        $rows = $pdo->query('SELECT id, nama, jabatan, deskripsi_singkat, tentang_saya, foto, sosmed FROM siswa ORDER BY sort_order, id')->fetchAll();
        foreach ($rows as &$row) {
            if (!empty($row['sosmed']) && is_string($row['sosmed'])) {
                $decoded = json_decode($row['sosmed'], true);
                $row['sosmed'] = is_array($decoded) ? $decoded : [];
            } elseif (!is_array($row['sosmed'] ?? null)) {
                $row['sosmed'] = [];
            }
        }
        unset($row);
        return $rows;
    } catch (Throwable $exception) {
        return $fallback;
    }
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
