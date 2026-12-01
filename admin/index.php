<?php
// admin/index.php — Dashboard
require __DIR__ . '/../includes/bootstrap.php';
require_admin();
require __DIR__ . '/partials/layout.php';

$count = fn(string $table): int => (int) $pdo->query("SELECT COUNT(*) FROM `{$table}`")->fetchColumn();

$cards = [
    ['Anggota',   $count('siswa'),      'siswa.php'],
    ['Pengurus',  $count('pengurus'),   'pengurus.php'],
    ['Foto Galeri', $count('galeri'),   'galeri.php'],
    ['Jejak Kelas', $count('perjalanan'), 'perjalanan.php'],
    ['Kompetensi', $count('skills'),    'skills.php'],
    ['Kegiatan & Project', $count('projects'), 'projects.php'],
    ['Kontak',    $count('contacts'),   'contacts.php'],
];

// Peringatan bila password masih bawaan
$stmt = $pdo->prepare('SELECT password_hash FROM admins WHERE id = ?');
$stmt->execute([$_SESSION['admin_id']]);
$hash = $stmt->fetchColumn();
$defaultPassword = $hash && password_verify('admin123', $hash);

admin_head('Dashboard');
?>

      <?php if ($defaultPassword): ?>
        <div class="notice">
          <span>Password admin masih bawaan (<strong>admin123</strong>). Segera ganti supaya orang lain tidak bisa mengubah website.</span>
          <a href="akun.php" class="btn btn-primary btn-sm">Ganti Password</a>
        </div>
      <?php endif; ?>

      <div class="stats-grid">
        <?php foreach ($cards as [$label, $total, $href]): ?>
          <a href="<?php echo $href; ?>" class="stat-card">
            <p class="stat-label"><?php echo e(strtoupper($label)); ?></p>
            <p class="stat-value accent"><?php echo $total; ?></p>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="box">
        <div class="box-header">
          <span class="box-title">Kelola Konten Website</span>
        </div>
        <div class="box-body">
          <div class="link-list">
            <a href="profile.php" class="link-card"><strong>Profil Kelas</strong><span>Nama, angkatan, foto utama, wali kelas, statistik</span></a>
            <a href="siswa.php" class="link-card"><strong>Anggota</strong><span>Tambah, ubah, hapus siswa + foto</span></a>
            <a href="pengurus.php" class="link-card"><strong>Pengurus</strong><span>Ketua, wakil, sekretaris, bendahara</span></a>
            <a href="perjalanan.php" class="link-card"><strong>Jejak Kelas</strong><span>Linimasa di halaman Tentang</span></a>
            <a href="galeri.php" class="link-card"><strong>Galeri</strong><span>Unggah foto kegiatan per kategori</span></a>
            <a href="contacts.php" class="link-card"><strong>Kontak</strong><span>Tampil di footer website</span></a>
          </div>
        </div>
      </div>

<?php admin_foot(); ?>
