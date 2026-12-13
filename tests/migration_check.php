<?php
/**
 * Uji migrasi skema. Jalankan: php tests/migration_check.php
 *
 * Skenario yang diuji, masing-masing di database sementara sendiri:
 *  1. DB baru (kosong)      -> seluruh tabel terbaru + versi 2.
 *  2. DB versi 1 (data ada) -> login_attempts dibuat, data lama utuh, versi 2.
 *  3. Migrasi diulang       -> aman (idempotent), data tetap utuh.
 * Database uji dibuat dan dihapus otomatis.
 */

if (!isset($argv[1])) {
    $failed = 0;
    foreach (['new', 'v1'] as $mode) {
        foreach ([0, 1] as $reuse) {
            $args = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__FILE__) . " {$mode}" . ($reuse ? ' reuse' : '');
            passthru($args, $code);
            $failed += $code === 0 ? 0 : 1;
        }
    }
    echo $failed ? "GAGAL: {$failed} skenario migrasi gagal.\n" : "OK: semua skenario migrasi lolos.\n";
    exit($failed ? 1 : 0);
}

$mode = $argv[1];
$reuse = isset($argv[2]);
$dbName = 'web_profile_rpl1_migtest_' . $mode;
$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbPort = getenv('DB_PORT') ?: '3306';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';

function check(bool $ok, string $label): void
{
    if (!$ok) {
        fwrite(STDERR, "  GAGAL: {$label}\n");
        exit(1);
    }
    echo "  ok: {$label}\n";
}

function table_exists(PDO $pdo, string $table): bool
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?');
    $stmt->execute([$table]);
    return (int) $stmt->fetchColumn() > 0;
}

$opts = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
$server = new PDO("mysql:host={$dbHost};port={$dbPort};charset=utf8mb4", $dbUser, $dbPass, $opts);

if (!$reuse) {
    $server->exec("DROP DATABASE IF EXISTS `{$dbName}`");
    $server->exec("CREATE DATABASE `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $server->exec("USE `{$dbName}`");

    if ($mode === 'v1') {
        // Tiruan DB versi 1: skema dasar + data pengguna.
        $server->exec("CREATE TABLE settings (k VARCHAR(60) PRIMARY KEY, v TEXT) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $server->exec("CREATE TABLE admins (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $server->exec("INSERT INTO settings (k, v) VALUES ('schema_version', '1'), ('seeded', '1')");
        $server->exec("INSERT INTO admins (username, password_hash) VALUES ('adminlama', 'hash-lama')");
    }
} else {
    // Jalankan ulang migrasi: turunkan versi tanpa menyentuh data.
    $fresh = new PDO("mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4", $dbUser, $dbPass, $opts);
    $fresh->exec("UPDATE settings SET v = '1' WHERE k = 'schema_version'");
    $fresh = null;
}
$server = null;

putenv("DB_NAME={$dbName}");
require dirname(__DIR__) . '/includes/bootstrap.php';

echo "skenario {$mode}" . ($reuse ? ' (diulang)' : '') . ":\n";

check(schema_version($pdo) === 2, 'schema_version = 2');
check(!needs_migration($pdo), 'needs_migration() false setelah migrasi');

if ($mode === 'new') {
    foreach (['admins', 'profile', 'skills', 'projects', 'contacts', 'settings', 'siswa', 'pengurus', 'perjalanan', 'galeri', 'pembuat', 'login_attempts'] as $table) {
        check(table_exists($pdo, $table), "tabel {$table} ada");
    }
} else {
    check(table_exists($pdo, 'login_attempts'), 'login_attempts dibuat oleh migrasi v2');
    $admin = $pdo->query("SELECT password_hash FROM admins WHERE username = 'adminlama'")->fetch();
    check($admin !== false && $admin['password_hash'] === 'hash-lama', 'data admin versi 1 tidak hilang/berubah');
}

if ($reuse) {
    $cleanup = new PDO("mysql:host={$dbHost};port={$dbPort};charset=utf8mb4", $dbUser, $dbPass, $opts);
    $cleanup->exec("DROP DATABASE IF EXISTS `{$dbName}`");
}
