<?php
// admin/contacts.php — CRUD Contacts
require __DIR__ . '/../includes/bootstrap.php';

if (!isset($_SESSION['admin_id'])) {
    redirect('login.php');
}

$platforms = ['Email', 'GitHub', 'Instagram', 'LinkedIn', 'Twitter', 'WhatsApp', 'Telegram', 'Website', 'Lainnya'];

$success = null;
$error = null;

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'add' || $action === 'edit') {
            $platform = trim($_POST['platform'] ?? '');
            $label = trim($_POST['label'] ?? '');
            $value = trim($_POST['value'] ?? '');
            $url = trim($_POST['url'] ?? '');
            $sort_order = (int) ($_POST['sort_order'] ?? 1);

            if ($label === '' || $value === '' || !in_array($platform, $platforms, true)) {
                $error = 'Platform, label, dan nilai wajib valid.';
            } else {
                if ($action === 'add') {
                    $stmt = $pdo->prepare('INSERT INTO contacts (platform, label, value, url, sort_order) VALUES (?, ?, ?, ?, ?)');
                    $stmt->execute([$platform, $label, $value, $url, $sort_order]);
                    flash('success', 'Kontak berhasil ditambahkan.');
                } else {
                    $stmt = $pdo->prepare('UPDATE contacts SET platform=?, label=?, value=?, url=?, sort_order=? WHERE id=?');
                    $stmt->execute([$platform, $label, $value, $url, $sort_order, (int) $_POST['id']]);
                    flash('success', 'Kontak berhasil diperbarui.');
                }
                redirect('contacts.php');
            }
        } elseif ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            $stmt = $pdo->prepare('DELETE FROM contacts WHERE id = ?');
            $stmt->execute([$id]);
            flash('success', 'Kontak berhasil dihapus.');
            redirect('contacts.php');
        }
    }
}

// Mode edit
$edit_contact = null;
if (isset($_GET['edit']) && $_GET['edit'] !== 'new') {
    $stmt = $pdo->prepare('SELECT * FROM contacts WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit_contact = $stmt->fetch() ?: null;
}

$contacts = $pdo->query('SELECT * FROM contacts ORDER BY sort_order, id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contacts - Admin</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="admin-layout">

  <?php include 'partials/sidebar.php'; ?>

  <div class="main">

    <div class="topbar">
      <div style="display:flex;align-items:center;gap:0.75rem">
        <button class="sidebar-toggle" onclick="toggleSidebar()" aria-label="Toggle sidebar">
          <svg viewBox="0 0 24 24" style="width:20px;height:20px;stroke:var(--body);fill:none;stroke-width:1.75;stroke-linecap:round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <span class="topbar-title">Contacts</span>
      </div>
    </div>

    <div class="page-content">

      <?php
      $flash = get_flash();
      if ($flash) {
          echo '<div class="alert alert-' . e($flash['type'] === 'success' ? 'success' : 'error') . '">' . e($flash['message']) . '</div>';
      }
      if ($error) {
          echo '<div class="alert alert-error">' . e($error) . '</div>';
      }
      ?>

      <!-- Form Tambah / Edit -->
      <div class="box">
        <div class="box-header">
          <span class="box-title"><?php echo $edit_contact ? 'Edit Kontak' : 'Tambah Kontak'; ?></span>
          <?php if ($edit_contact): ?>
            <a href="contacts.php" class="btn btn-ghost btn-sm">Batal</a>
          <?php endif; ?>
        </div>
        <div class="box-body">
          <form method="POST" action="contacts.php">
            <?php echo csrf_field(); ?>
            <?php if ($edit_contact): ?>
              <input type="hidden" name="id" value="<?php echo $edit_contact['id']; ?>">
              <input type="hidden" name="action" value="edit">
            <?php else: ?>
              <input type="hidden" name="action" value="add">
            <?php endif; ?>

            <div class="form-grid">
              <div class="field">
                <label for="platform">Platform</label>
                <select id="platform" name="platform" required>
                  <?php foreach ($platforms as $p): ?>
                    <option value="<?php echo $p; ?>"
                      <?php echo ($edit_contact['platform'] ?? '') === $p ? 'selected' : ''; ?>>
                      <?php echo $p; ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="field">
                <label for="label">Label Tampil</label>
                <input type="text" id="label" name="label"
                  value="<?php echo htmlspecialchars($edit_contact['label'] ?? ''); ?>"
                  placeholder="Contoh: Email" required>
              </div>
              <div class="field">
                <label for="value">Nilai / Alamat</label>
                <input type="text" id="value" name="value"
                  value="<?php echo htmlspecialchars($edit_contact['value'] ?? ''); ?>"
                  placeholder="Contoh: nama@email.com" required>
                <span class="field-hint">Teks yang ditampilkan di website.</span>
              </div>
              <div class="field">
                <label for="url">URL / Link</label>
                <input type="text" id="url" name="url"
                  value="<?php echo htmlspecialchars($edit_contact['url'] ?? ''); ?>"
                  placeholder="mailto:... atau https://...">
                <span class="field-hint">Link ketika kontak diklik.</span>
              </div>
              <div class="field">
                <label for="sort_order">Urutan</label>
                <input type="number" id="sort_order" name="sort_order"
                  value="<?php echo htmlspecialchars($edit_contact['sort_order'] ?? 1); ?>" min="1">
              </div>
            </div>

            <div class="form-actions">
              <button type="submit" class="btn btn-primary">
                <?php echo $edit_contact ? 'Simpan Perubahan' : 'Tambah Kontak'; ?>
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Daftar Contacts -->
      <div class="box">
        <div class="box-header">
          <span class="box-title">Daftar Kontak (<?php echo count($contacts); ?>)</span>
        </div>
        <?php if (empty($contacts)): ?>
          <div class="empty-state">
            <p>Belum ada kontak yang ditambahkan.</p>
          </div>
        <?php else: ?>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>#</th>
                  <th>Platform</th>
                  <th>Label</th>
                  <th>Nilai</th>
                  <th>Urutan</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($contacts as $i => $contact): ?>
                <tr>
                  <td style="color:var(--muted)"><?php echo $i + 1; ?></td>
                  <td><span class="badge badge-muted"><?php echo htmlspecialchars($contact['platform']); ?></span></td>
                  <td><?php echo htmlspecialchars($contact['label']); ?></td>
                  <td style="color:var(--muted);font-size:0.8125rem"><?php echo htmlspecialchars($contact['value']); ?></td>
                  <td style="color:var(--muted)"><?php echo $contact['sort_order']; ?></td>
                  <td>
                    <div class="td-actions">
                      <a href="contacts.php?edit=<?php echo $contact['id']; ?>" class="btn btn-ghost btn-sm">Edit</a>
                      <form method="POST" action="contacts.php" style="display:inline"
                            onsubmit="return confirm('Hapus kontak ini?')">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $contact['id']; ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>

    </div><!-- /page-content -->
  </div><!-- /main -->
</div><!-- /admin-layout -->

<script>
function toggleSidebar() {
  document.querySelector('.sidebar').classList.toggle('open');
}
</script>
</body>
</html>
