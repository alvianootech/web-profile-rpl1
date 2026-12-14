<?php
// Shared bootstrap for the admin panel.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbName = getenv('DB_NAME') ?: 'web_profile_rpl1';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';
$dbPort = getenv('DB_PORT') ?: '3306';

/** Versi skema tertinggi yang didukung kode ini; naikkan bersama perubahan skema. */
const SCHEMA_VERSION = 2;

try {
    $server = new PDO(
        "mysql:host={$dbHost};port={$dbPort};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
    $server->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $pdo = new PDO(
        "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );

    // Migrasi bertahap: tiap langkah dijaga versi dan idempotent (IF NOT EXISTS),
    // jadi aman diulang dan tidak menghapus data yang sudah ada.
    if (needs_migration($pdo)) {
    $currentVersion = schema_version($pdo);

    // v1 - skema dasar.
    if ($currentVersion < 1) {
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS profile (
        id TINYINT UNSIGNED PRIMARY KEY,
        full_name VARCHAR(150) NOT NULL,
        display_name VARCHAR(150) NOT NULL,
        role VARCHAR(150) DEFAULT NULL,
        tagline VARCHAR(255) DEFAULT NULL,
        hero_desc TEXT,
        about TEXT,
        photo VARCHAR(255) DEFAULT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS skills (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        category VARCHAR(50) NOT NULL,
        sort_order INT NOT NULL DEFAULT 1
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS projects (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(150) NOT NULL,
        description TEXT,
        tech VARCHAR(255) DEFAULT NULL,
        demo_url VARCHAR(255) DEFAULT NULL,
        repo_url VARCHAR(255) DEFAULT NULL,
        thumbnail VARCHAR(255) DEFAULT NULL,
        status VARCHAR(20) NOT NULL DEFAULT 'draft',
        featured TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS contacts (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        platform VARCHAR(50) NOT NULL,
        label VARCHAR(100) NOT NULL,
        value VARCHAR(255) NOT NULL,
        url VARCHAR(255) DEFAULT NULL,
        sort_order INT NOT NULL DEFAULT 1
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        k VARCHAR(60) PRIMARY KEY,
        v TEXT
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS siswa (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(150) NOT NULL,
        jabatan VARCHAR(80) NOT NULL DEFAULT 'Anggota',
        deskripsi_singkat VARCHAR(255) DEFAULT NULL,
        tentang_saya TEXT DEFAULT NULL,
        foto VARCHAR(255) DEFAULT NULL,
        sosmed JSON DEFAULT NULL,
        sort_order INT NOT NULL DEFAULT 1
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // DB pra-skema belum punya kolom ini (CREATE IF NOT EXISTS tidak menambah kolom).
    if (!schema_has_column($pdo, 'siswa', 'tentang_saya')) {
        $pdo->exec('ALTER TABLE siswa ADD COLUMN tentang_saya TEXT DEFAULT NULL');
    }
    if (!schema_has_column($pdo, 'siswa', 'sosmed')) {
        $pdo->exec('ALTER TABLE siswa ADD COLUMN sosmed JSON DEFAULT NULL');
    }

    $pdo->exec("CREATE TABLE IF NOT EXISTS pengurus (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(150) NOT NULL,
        jabatan VARCHAR(80) NOT NULL,
        sort_order INT NOT NULL DEFAULT 1
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS perjalanan (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        tahun VARCHAR(20) NOT NULL,
        judul VARCHAR(150) NOT NULL,
        deskripsi TEXT,
        sort_order INT NOT NULL DEFAULT 1
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS galeri (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        kategori VARCHAR(80) NOT NULL,
        judul VARCHAR(150) NOT NULL,
        foto VARCHAR(255) NOT NULL,
        sort_order INT NOT NULL DEFAULT 1
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS pembuat (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(150) NOT NULL,
        peran VARCHAR(100) DEFAULT NULL,
        foto VARCHAR(255) DEFAULT NULL,
        sort_order INT NOT NULL DEFAULT 1
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    // v2 - rate limit login; dijalankan juga untuk DB yang sudah ber versi 1.
    if ($currentVersion < 2) {
        $pdo->exec("CREATE TABLE IF NOT EXISTS login_attempts (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            ip VARCHAR(45) NOT NULL,
            username VARCHAR(100) NOT NULL,
            attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_attempt (ip, username, attempted_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    set_setting($pdo, 'schema_version', (string) SCHEMA_VERSION);
    }

    seed_class_content($pdo);

    // Akun admin pertama hanya dibuat dari environment; tidak ada password hardcode.
    $adminExists = $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
    $seedUser = getenv('ADMIN_USER');
    $seedPass = getenv('ADMIN_PASS');
    if (!$adminExists && $seedUser && $seedPass) {
        $stmt = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
        $stmt->execute([$seedUser, password_hash($seedPass, PASSWORD_DEFAULT)]);
    }
} catch (Throwable $exception) {
    http_response_code(500);
    echo '<!doctype html><meta charset="utf-8"><title>Database tidak terhubung</title>';
    echo '<h1>Database belum terhubung</h1>';
    echo '<p>Pastikan MySQL Laragon aktif dan database dapat diakses.</p>';
    error_log('Gagal terhubung ke database: ' . $exception->getMessage());
    exit;
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

/** Hapus sesi + cookie; dipakai logout.php dan saat akun admin hilang. */
function destroy_session(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'] ?? '/',
            'domain' => $params['domain'] ?? '',
            'secure' => $params['secure'] ?? false,
            'httponly' => $params['httponly'] ?? true,
            'samesite' => $params['samesite'] ?? 'Lax',
        ]);
    }
    session_destroy();
}

function csrf_field(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') . '">';
}

function csrf_verify(): bool
{
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

// Batas percobaan login: 5 gagal per IP+username dalam 15 menit.
const LOGIN_MAX_ATTEMPTS = 5;
const LOGIN_WINDOW_MINUTES = 15;

function login_client_ip(): string
{
    // Hanya REMOTE_ADDR; header X-Forwarded-For bisa dipalsukan.
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/** Sisa detik blokir; 0 berarti boleh mencoba. */
function login_throttle(PDO $pdo, string $username): int
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) AS n, TIMESTAMPDIFF(SECOND, MIN(attempted_at), NOW()) AS elapsed
         FROM login_attempts
         WHERE ip = ? AND username = ? AND attempted_at > NOW() - INTERVAL ' . LOGIN_WINDOW_MINUTES . ' MINUTE'
    );
    $stmt->execute([login_client_ip(), $username]);
    $row = $stmt->fetch();
    if (!$row || (int) $row['n'] < LOGIN_MAX_ATTEMPTS) {
        return 0;
    }
    return max(1, LOGIN_WINDOW_MINUTES * 60 - (int) $row['elapsed']);
}

function login_record_failure(PDO $pdo, string $username): void
{
    $pdo->prepare('INSERT INTO login_attempts (ip, username) VALUES (?, ?)')
        ->execute([login_client_ip(), $username]);
    $pdo->exec('DELETE FROM login_attempts WHERE attempted_at < NOW() - INTERVAL 1 DAY');
}

function login_clear_failures(PDO $pdo, string $username): void
{
    $pdo->prepare('DELETE FROM login_attempts WHERE ip = ? AND username = ?')
        ->execute([login_client_ip(), $username]);
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : null;
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function upload_image(string $fieldName, int $maxMb = 2): array
{
    if (!isset($_FILES[$fieldName]) || ($_FILES[$fieldName]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['path' => null, 'error' => null];
    }

    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['path' => null, 'error' => 'Gagal mengunggah gambar.'];
    }
    if ($file['size'] > $maxMb * 1024 * 1024) {
        return ['path' => null, 'error' => "Ukuran gambar maksimal {$maxMb} MB."];
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $mime = mime_content_type($file['tmp_name']) ?: '';
    if (!isset($allowed[$mime])) {
        return ['path' => null, 'error' => 'Format gambar harus JPG, PNG, atau WebP.'];
    }

    $uploadDir = dirname(__DIR__) . '/assets/uploads';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true)) {
        return ['path' => null, 'error' => 'Folder upload tidak dapat dibuat.'];
    }

    $filename = 'img_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $filename)) {
        return ['path' => null, 'error' => 'Gambar tidak dapat disimpan.'];
    }

    return ['path' => 'assets/uploads/' . $filename, 'error' => null];
}

function delete_uploaded_file(?string $path): void
{
    if (!$path || str_starts_with($path, 'assets/images/')) {
        return;
    }

    $uploadDir = realpath(dirname(__DIR__) . '/assets/uploads');
    if ($uploadDir === false) {
        return;
    }

    // realpath() me-resolve ".." dan symlink; traversal keluar folder uploads tertolak.
    $fullPath = realpath(dirname(__DIR__) . '/' . ltrim($path, '/\\'));
    if ($fullPath === false || !is_file($fullPath)) {
        return;
    }
    if (!str_starts_with($fullPath, $uploadDir . DIRECTORY_SEPARATOR)) {
        return;
    }

    unlink($fullPath);
}

function require_admin(): void
{
    global $pdo;
    if (!isset($_SESSION['admin_id'])) {
        redirect('login.php');
    }
    // ponytail: cek password bawaan tiap request; tambah kolom must_change_password kalau perlu hemat query.
    if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') !== 'akun.php') {
        $stmt = $pdo->prepare('SELECT password_hash FROM admins WHERE id = ?');
        $stmt->execute([$_SESSION['admin_id']]);
        $hash = $stmt->fetchColumn();
        if ($hash && password_verify('admin123', $hash)) {
            redirect('akun.php');
        }
    }
}

function get_settings(PDO $pdo): array
{
    $out = [];
    foreach ($pdo->query('SELECT k, v FROM settings')->fetchAll() as $row) {
        $out[$row['k']] = $row['v'] ?? '';
    }
    return $out;
}

function set_setting(PDO $pdo, string $key, string $value): void
{
    $stmt = $pdo->prepare('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)');
    $stmt->execute([$key, $value]);
}

function next_sort_order(PDO $pdo, string $table): int
{
    // $table selalu konstanta dari kode, bukan input pengguna.
    return (int) $pdo->query("SELECT COALESCE(MAX(sort_order), 0) + 1 FROM `{$table}`")->fetchColumn();
}

/**
 * True bila versi skema di database tertinggal dari kode.
 * Tabel settings dibuat lebih dulu karena versi disimpan di sana.
 */
function needs_migration(PDO $pdo): bool
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        k VARCHAR(60) PRIMARY KEY,
        v TEXT
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    return schema_version($pdo) < SCHEMA_VERSION;
}

/**
 * Baca versi skema yang tersimpan di settings; 0 bila belum ada.
 */
function schema_version(PDO $pdo): int
{
    $stmt = $pdo->prepare('SELECT v FROM settings WHERE k = ?');
    $stmt->execute(['schema_version']);
    return (int) ($stmt->fetchColumn() ?: 0);
}

function schema_has_column(PDO $pdo, string $table, string $column): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?'
    );
    $stmt->execute([$table, $column]);
    return (int) $stmt->fetchColumn() > 0;
}

function seed_class_content(PDO $pdo): void
{
    $done = $pdo->query("SELECT COUNT(*) FROM settings WHERE k = 'seeded'")->fetchColumn();
    if ($done) {
        return;
    }

    $kelasFile = dirname(__DIR__) . '/data/kelas.php';
    $siswaFile = dirname(__DIR__) . '/data/siswa.php';
    $kelas = is_file($kelasFile) ? (require $kelasFile) : [];
    $siswa = is_file($siswaFile) ? (require $siswaFile) : [];

    // Jalur seed resmi adalah dump SQL di folder database/. Bila file statis
    // tidak ada, jangan tandai seeded: halaman publik memakai fallback kosong
    // dan admin mengisi data manual lewat panel.
    if (!$kelas && !$siswa) {
        return;
    }

    $pdo->beginTransaction();
    try {
        $hasProfile = $pdo->query('SELECT COUNT(*) FROM profile WHERE id = 1')->fetchColumn();
        if (!$hasProfile) {
            $stmt = $pdo->prepare('INSERT INTO profile (id, full_name, display_name, role, tagline, hero_desc, about, photo)
                VALUES (1, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                ($kelas['nama'] ?? 'XII RPL 1') . ' ' . ($kelas['sekolah'] ?? ''),
                $kelas['nama'] ?? 'XII RPL 1',
                'Rekayasa Perangkat Lunak',
                'Belajar, berkarya, dan tumbuh bersama.',
                $kelas['hero_lead'] ?? '',
                $kelas['deskripsi'] ?? '',
                $kelas['hero_foto'] ?? '',
            ]);
        }

        $wali = $kelas['wali_kelas'] ?? [];
        $stat = $kelas['statistik'] ?? [];
        $settings = [
            'sekolah'        => $kelas['sekolah'] ?? '',
            'angkatan'       => $kelas['angkatan'] ?? '',
            'wali_nama'      => $wali['nama'] ?? '',
            'wali_peran'     => $wali['peran'] ?? 'Wali Kelas',
            'wali_foto'      => $wali['foto'] ?? '',
            'wali_keterangan' => $wali['keterangan'] ?? '',
            'stat_guru'      => (string) ($stat['guru'] ?? 1),
            'stat_kegiatan'  => (string) ($stat['kegiatan'] ?? 0),
        ];
        foreach ($settings as $k => $v) {
            set_setting($pdo, $k, (string) $v);
        }

        $insSiswa = $pdo->prepare('INSERT INTO siswa (nama, jabatan, deskripsi_singkat, tentang_saya, foto, sosmed, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)');
        foreach (array_values($siswa) as $i => $row) {
            $sosmed = !empty($row['sosmed']) ? json_encode($row['sosmed']) : null;
            $insSiswa->execute([
                $row['nama'],
                $row['jabatan'] ?? 'Anggota',
                $row['deskripsi_singkat'] ?? '',
                $row['tentang_saya'] ?? '',
                $row['foto'] ?? '',
                $sosmed,
                $i + 1
            ]);
        }

        $insPengurus = $pdo->prepare('INSERT INTO pengurus (nama, jabatan, sort_order) VALUES (?, ?, ?)');
        foreach (array_values($kelas['pengurus'] ?? []) as $i => $row) {
            $insPengurus->execute([$row['nama'], $row['jabatan'], $i + 1]);
        }

        $insJejak = $pdo->prepare('INSERT INTO perjalanan (tahun, judul, deskripsi, sort_order) VALUES (?, ?, ?, ?)');
        foreach (array_values($kelas['perjalanan'] ?? []) as $i => $row) {
            $insJejak->execute([$row['tahun'], $row['judul'], $row['deskripsi'] ?? '', $i + 1]);
        }

        $insGaleri = $pdo->prepare('INSERT INTO galeri (kategori, judul, foto, sort_order) VALUES (?, ?, ?, ?)');
        foreach (array_values($kelas['galeri'] ?? []) as $i => $row) {
            $insGaleri->execute([$row['kategori'], $row['judul'], $row['foto'], $i + 1]);
        }

        set_setting($pdo, 'seeded', '1');
        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
}

/**
 * Tambah / ubah / hapus untuk tabel teks sederhana (tanpa foto).
 * $fields: ['kolom' => ['label' => 'Nama', 'required' => true, 'int' => false]]
 * Mengembalikan pesan error, atau redirect saat berhasil.
 */
function crud_handle(PDO $pdo, string $table, array $fields, string $page, string $noun): ?string
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return null;
    }
    if (!csrf_verify()) {
        return 'Token keamanan tidak valid.';
    }

    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM `{$table}` WHERE id = ?")->execute([$id]);
        flash('success', "{$noun} berhasil dihapus.");
        redirect($page);
    }
    if ($action !== 'add' && $action !== 'edit') {
        return null;
    }

    $values = [];
    foreach ($fields as $name => $cfg) {
        $raw = trim((string) ($_POST[$name] ?? ''));
        if (!empty($cfg['int'])) {
            $values[$name] = (int) $raw;
            continue;
        }
        if (!empty($cfg['required']) && $raw === '') {
            return ($cfg['label'] ?? $name) . ' wajib diisi.';
        }
        $values[$name] = $raw;
    }
    if (isset($values['sort_order']) && $values['sort_order'] <= 0) {
        if ($action === 'add') {
            $values['sort_order'] = next_sort_order($pdo, $table);
        } else {
            $stmt = $pdo->prepare("SELECT sort_order FROM `{$table}` WHERE id = ?");
            $stmt->execute([$id]);
            $oldSort = $stmt->fetchColumn();
            $values['sort_order'] = $oldSort !== false ? (int) $oldSort : next_sort_order($pdo, $table);
        }
    }

    $cols = array_keys($values);
    if ($action === 'add') {
        $sql = "INSERT INTO `{$table}` (" . implode(',', array_map(fn($c) => "`{$c}`", $cols)) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')';
        $pdo->prepare($sql)->execute(array_values($values));
        flash('success', "{$noun} berhasil ditambahkan.");
    } else {
        $sql = "UPDATE `{$table}` SET " . implode(',', array_map(fn($c) => "`{$c}`=?", $cols)) . ' WHERE id = ?';
        $pdo->prepare($sql)->execute([...array_values($values), $id]);
        flash('success', "{$noun} berhasil diperbarui.");
    }
    redirect($page);
    return null;
}
