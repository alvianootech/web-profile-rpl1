<?php
// admin/partials/layout.php - kerangka halaman admin (head + sidebar + topbar)

function admin_head(string $title, ?string $error = null): void
{
    $flash = get_flash();
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo e($title); ?> - Admin XII RPL 1</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="admin-layout">

  <?php include __DIR__ . '/sidebar.php'; ?>

  <div class="main">

    <div class="topbar">
      <div style="display:flex;align-items:center;gap:0.75rem">
        <button class="sidebar-toggle" onclick="toggleSidebar()" aria-label="Buka menu">
          <svg viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <span class="topbar-title"><?php echo e($title); ?></span>
      </div>
      <div class="topbar-actions">
        <a href="../index.php" class="btn btn-ghost btn-sm" target="_blank" rel="noopener">Lihat Website ↗</a>
        <a href="logout.php" class="btn btn-ghost btn-sm" onclick="return showLogoutModal(event)">Logout</a>
      </div>
    </div>

    <div class="page-content">
<?php
    if ($flash) {
        echo '<div class="alert alert-' . ($flash['type'] === 'success' ? 'success' : 'error') . '">' . e($flash['message']) . '</div>';
    }
    if ($error) {
        echo '<div class="alert alert-error">' . e($error) . '</div>';
    }
}

function admin_foot(): void
{
    ?>
    </div><!-- /page-content -->
  </div><!-- /main -->
</div><!-- /admin-layout -->

<script>
function toggleSidebar() {
  document.querySelector('.sidebar').classList.toggle('open');
}

function showLogoutModal(e) {
  e.preventDefault();
  document.getElementById('logoutModal').classList.add('active');
  return false;
}

function hideLogoutModal() {
  document.getElementById('logoutModal').classList.remove('active');
}

function confirmLogout() {
  window.location.href = 'logout.php';
}

// Close modal on ESC key
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    hideLogoutModal();
  }
});

// Close modal when clicking outside
document.getElementById('logoutModal')?.addEventListener('click', function(e) {
  if (e.target === this) {
    hideLogoutModal();
  }
});
</script>

<div id="logoutModal" class="modal-overlay">
  <div class="modal-content">
    <div class="modal-header">
      <h2>Keluar Panel Admin</h2>
    </div>
    <div class="modal-body">
      <p>Yakin ingin keluar sebagai admin?</p>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-ghost" onclick="hideLogoutModal()">Batal</button>
      <button type="button" class="btn btn-primary" onclick="confirmLogout()">Keluar</button>
    </div>
  </div>
</div>
</body>
</html>
<?php
}

/** Thumbnail kecil untuk tabel; jatuh ke kotak inisial bila foto kosong. */
function admin_thumb(?string $path, string $label = ''): string
{
    if (!$path) {
        $initial = strtoupper(substr(trim($label), 0, 1)) ?: '–';
        return '<span class="thumb-empty">' . e($initial) . '</span>';
    }
    return '<img class="thumb" src="../' . e($path) . '" alt="" loading="lazy">';
}
