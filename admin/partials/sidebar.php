<?php
// admin/partials/sidebar.php — Sidebar navigasi admin (disertakan di setiap halaman admin)
$current = basename($_SERVER['PHP_SELF']);

$icons = [
    'grid'   => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>',
    'school' => '<path d="M3 10l9-6 9 6-9 6z"/><path d="M7 12.5V17c0 1.5 2.2 3 5 3s5-1.5 5-3v-4.5"/>',
    'user'   => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
    'users'  => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
    'badge'  => '<circle cx="12" cy="8" r="5"/><path d="M8.5 13L7 22l5-3 5 3-1.5-9"/>',
    'route'  => '<circle cx="6" cy="19" r="2"/><circle cx="18" cy="5" r="2"/><path d="M8 19h7a3 3 0 0 0 0-6H9a3 3 0 0 1 0-6h7"/>',
    'image'  => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/>',
    'pulse'  => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
    'folder' => '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>',
    'phone'  => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>',
    'lock'   => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
    'ext'    => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>',
];

$sections = [
    'Menu' => [
        ['index.php', 'Dashboard', 'grid'],
    ],
    'Konten Kelas' => [
        ['profile.php',   'Profil Kelas',  'school'],
        ['siswa.php',     'Anggota',       'users'],
        ['pengurus.php',  'Pengurus',      'badge'],
        ['perjalanan.php', 'Jejak Kelas',  'route'],
        ['galeri.php',    'Galeri',        'image'],
    ],
    'Tambahan' => [
        ['skills.php',   'Kompetensi',        'pulse'],
        ['projects.php', 'Kegiatan & Project', 'folder'],
        ['contacts.php', 'Kontak',            'phone'],
    ],
    'Pengaturan' => [
        ['akun.php', 'Akun Admin', 'lock'],
    ],
];
?>
<aside class="sidebar" id="sidebar">

  <div class="sidebar-header">
    <div class="sidebar-logo">
      <img src="../assets/images/Logo-Kelas-RPL-1.jpg" alt="Logo XII RPL 1">
      <span>ADMIN XII RPL 1</span>
    </div>
  </div>

  <nav class="sidebar-nav">
    <?php foreach ($sections as $label => $items): ?>
    <div class="nav-section">
      <p class="nav-section-label"><?php echo htmlspecialchars(strtoupper($label)); ?></p>
      <?php foreach ($items as [$href, $text, $icon]): ?>
      <a href="<?php echo $href; ?>" class="nav-item <?php echo $current === $href ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24"><?php echo $icons[$icon]; ?></svg>
        <?php echo htmlspecialchars($text); ?>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>

    <div class="nav-section">
      <p class="nav-section-label">WEBSITE</p>
      <a href="../index.php" class="nav-item" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24"><?php echo $icons['ext']; ?></svg>
        Lihat Website
      </a>
    </div>
  </nav>

  <div class="sidebar-footer">
    <div class="sidebar-user">
      <?php
      if (isset($_SESSION['admin_username'])) {
          echo '<strong>' . htmlspecialchars($_SESSION['admin_username']) . '</strong>';
      } else {
          echo '<strong>Administrator</strong>';
      }
      ?>
      <span>Admin Panel</span>
    </div>
    <a href="logout.php" class="btn btn-ghost btn-sm btn-full">Logout</a>
  </div>

</aside>
