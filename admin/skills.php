<?php
// admin/skills.php — CRUD Skills
require __DIR__ . '/../includes/bootstrap.php';

if (!isset($_SESSION['admin_id'])) {
    redirect('login.php');
}

$categories = ['Frontend', 'Backend', 'Database', 'Tools', 'Minat', 'Dipelajari'];

$success = null;
$error = null;

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'add' || $action === 'edit') {
            $name = trim($_POST['name'] ?? '');
            $category = trim($_POST['category'] ?? '');
            $sort_order = (int) ($_POST['sort_order'] ?? 1);
            if ($name === '' || !in_array($category, $categories, true)) {
                $error = 'Nama dan kategori wajib valid.';
            } else {
                if ($action === 'add') {
                    $stmt = $pdo->prepare('INSERT INTO skills (name, category, sort_order) VALUES (?, ?, ?)');
                    $stmt->execute([$name, $category, $sort_order]);
                    flash('success', 'Skill berhasil ditambahkan.');
                } else {
                    $id = (int) ($_POST['id'] ?? 0);
                    $stmt = $pdo->prepare('UPDATE skills SET name=?, category=?, sort_order=? WHERE id=?');
                    $stmt->execute([$name, $category, $sort_order, $id]);
                    flash('success', 'Skill berhasil diperbarui.');
                }
                redirect('skills.php');
            }
        } elseif ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            $stmt = $pdo->prepare('DELETE FROM skills WHERE id = ?');
            $stmt->execute([$id]);
            flash('success', 'Skill berhasil dihapus.');
            redirect('skills.php');
        }
    }
}

// Mode edit
$edit_skill = null;
if (isset($_GET['edit']) && $_GET['edit'] !== 'new') {
    $stmt = $pdo->prepare('SELECT * FROM skills WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit_skill = $stmt->fetch() ?: null;
}

$skills = $pdo->query('SELECT * FROM skills ORDER BY category, sort_order, id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Skills - Admin</title>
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
        <span class="topbar-title">Skills</span>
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
          <span class="box-title"><?php echo $edit_skill ? 'Edit Skill' : 'Tambah Skill'; ?></span>
          <?php if ($edit_skill): ?>
            <a href="skills.php" class="btn btn-ghost btn-sm">Batal</a>
          <?php endif; ?>
        </div>
        <div class="box-body">
          <form method="POST" action="skills.php">
            <?php echo csrf_field(); ?>
            <?php if ($edit_skill): ?>
              <input type="hidden" name="id" value="<?php echo $edit_skill['id']; ?>">
              <input type="hidden" name="action" value="edit">
            <?php else: ?>
              <input type="hidden" name="action" value="add">
            <?php endif; ?>

            <div class="form-grid">
              <div class="field">
                <label for="name">Nama Skill</label>
                <input type="text" id="name" name="name"
                  value="<?php echo htmlspecialchars($edit_skill['name'] ?? ''); ?>"
                  placeholder="Contoh: Laravel" required>
              </div>
              <div class="field">
                <label for="category">Kategori</label>
                <select id="category" name="category" required>
                  <optgroup label="Teknologi">
                    <?php foreach (['Frontend', 'Backend', 'Database', 'Tools'] as $cat): ?>
                      <option value="<?php echo $cat; ?>"
                        <?php echo ($edit_skill['category'] ?? '') === $cat ? 'selected' : ''; ?>>
                        <?php echo $cat; ?>
                      </option>
                    <?php endforeach; ?>
                  </optgroup>
                  <optgroup label="Lainnya">
                    <option value="Minat"
                      <?php echo ($edit_skill['category'] ?? '') === 'Minat' ? 'selected' : ''; ?>>
                      Bidang yang Diminati
                    </option>
                    <option value="Dipelajari"
                      <?php echo ($edit_skill['category'] ?? '') === 'Dipelajari' ? 'selected' : ''; ?>>
                      Sedang Dipelajari
                    </option>
                  </optgroup>
                </select>
                <span class="field-hint">Teknologi = tampil di bagian "Teknologi". Minat/Dipelajari = tampil di bagian tersendiri.</span>
              </div>
              <div class="field">
                <label for="sort_order">Urutan</label>
                <input type="number" id="sort_order" name="sort_order"
                  value="<?php echo htmlspecialchars($edit_skill['sort_order'] ?? 1); ?>"
                  min="1">
              </div>
            </div>

            <div class="form-actions">
              <button type="submit" class="btn btn-primary">
                <?php echo $edit_skill ? 'Simpan Perubahan' : 'Tambah Skill'; ?>
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Daftar Skills -->
      <div class="box">
        <div class="box-header">
          <span class="box-title">Daftar Skills (<?php echo count($skills); ?>)</span>
        </div>
        <?php if (empty($skills)): ?>
          <div class="empty-state">
            <p>Belum ada skill yang ditambahkan.</p>
          </div>
        <?php else: ?>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>#</th>
                  <th>Nama</th>
                  <th>Kategori</th>
                  <th>Urutan</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($skills as $i => $skill): ?>
                <tr>
                  <td style="color:var(--muted)"><?php echo $i + 1; ?></td>
                  <td><?php echo htmlspecialchars($skill['name']); ?></td>
                  <td><span class="badge badge-muted"><?php
                    $catLabels = ['Minat' => 'Bidang Diminati', 'Dipelajari' => 'Sedang Dipelajari'];
                    echo htmlspecialchars($catLabels[$skill['category']] ?? $skill['category']);
                  ?></span></td>
                  <td style="color:var(--muted)"><?php echo $skill['sort_order']; ?></td>
                  <td>
                    <div class="td-actions">
                      <a href="skills.php?edit=<?php echo $skill['id']; ?>" class="btn btn-ghost btn-sm">Edit</a>
                      <form method="POST" action="skills.php" style="display:inline"
                            onsubmit="return confirm('Hapus skill ini?')">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $skill['id']; ?>">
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
