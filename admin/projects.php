<?php
// admin/projects.php — CRUD Projects
require __DIR__ . '/../includes/bootstrap.php';

if (!isset($_SESSION['admin_id'])) {
    redirect('login.php');
}

$success = null;
$error = null;

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'add' || $action === 'edit') {
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $tech = trim($_POST['tech'] ?? '');
            $demo_url = trim($_POST['demo_url'] ?? '');
            $repo_url = trim($_POST['repo_url'] ?? '');
            $status = in_array($_POST['status'] ?? 'draft', ['draft', 'published'], true) ? $_POST['status'] : 'draft';
            $featured = (int) ($_POST['featured'] ?? 0) === 1 ? 1 : 0;

            if ($title === '') {
                $error = 'Judul project wajib diisi.';
            } else {
                $existing = null;
                if ($action === 'edit') {
                    $stmt = $pdo->prepare('SELECT * FROM projects WHERE id = ?');
                    $stmt->execute([(int) ($_POST['id'] ?? 0)]);
                    $existing = $stmt->fetch() ?: null;
                }

                $thumbnail = $existing['thumbnail'] ?? '';
                $upload = upload_image('thumbnail');
                if ($upload['error']) {
                    $error = $upload['error'];
                } else {
                    if ($upload['path']) {
                        delete_uploaded_file($thumbnail);
                        $thumbnail = $upload['path'];
                    }

                    if ($action === 'add') {
                        $stmt = $pdo->prepare('INSERT INTO projects (title, description, tech, demo_url, repo_url, thumbnail, status, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
                        $stmt->execute([$title, $description, $tech, $demo_url, $repo_url, $thumbnail, $status, $featured]);
                        flash('success', 'Project berhasil ditambahkan.');
                    } else {
                        $stmt = $pdo->prepare('UPDATE projects SET title=?, description=?, tech=?, demo_url=?, repo_url=?, thumbnail=?, status=?, featured=? WHERE id=?');
                        $stmt->execute([$title, $description, $tech, $demo_url, $repo_url, $thumbnail, $status, $featured, (int) $_POST['id']]);
                        flash('success', 'Project berhasil diperbarui.');
                    }
                    redirect('projects.php');
                }
            }
        } elseif ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            $stmt = $pdo->prepare('SELECT thumbnail FROM projects WHERE id = ?');
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            if ($row) {
                delete_uploaded_file($row['thumbnail']);
            }
            $stmt = $pdo->prepare('DELETE FROM projects WHERE id = ?');
            $stmt->execute([$id]);
            flash('success', 'Project berhasil dihapus.');
            redirect('projects.php');
        }
    }
}

// Mode edit
$edit_project = null;
if (isset($_GET['edit'])) {
    if ($_GET['edit'] === 'new') {
        $edit_project = null;
    } else {
        $stmt = $pdo->prepare('SELECT * FROM projects WHERE id = ?');
        $stmt->execute([(int) $_GET['edit']]);
        $edit_project = $stmt->fetch() ?: null;
    }
}

$projects = $pdo->query('SELECT * FROM projects ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Projects - Admin</title>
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
        <span class="topbar-title">Projects</span>
      </div>
      <?php if (!$edit_project): ?>
        <a href="projects.php?edit=new" class="btn btn-primary btn-sm">+ Tambah Project</a>
      <?php endif; ?>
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

      <?php if ($edit_project !== null || isset($_GET['edit'])): ?>
      <!-- Form Tambah / Edit -->
      <div class="box">
        <div class="box-header">
          <span class="box-title"><?php echo $edit_project ? 'Edit Project' : 'Tambah Project'; ?></span>
          <a href="projects.php" class="btn btn-ghost btn-sm">Batal</a>
        </div>
        <div class="box-body">
          <form method="POST" action="projects.php" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="<?php echo $edit_project ? 'edit' : 'add'; ?>">
            <?php if ($edit_project): ?>
              <input type="hidden" name="id" value="<?php echo $edit_project['id']; ?>">
            <?php endif; ?>

            <div class="form-grid">
              <div class="field field-full">
                <label for="title">Judul Project</label>
                <input type="text" id="title" name="title"
                  value="<?php echo htmlspecialchars($edit_project['title'] ?? ''); ?>"
                  placeholder="Nama project" required>
              </div>
              <div class="field field-full">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="3"
                  placeholder="Deskripsi singkat project..."><?php echo htmlspecialchars($edit_project['description'] ?? ''); ?></textarea>
              </div>
              <div class="field field-full">
                <label for="tech">Teknologi yang Digunakan</label>
                <input type="text" id="tech" name="tech"
                  value="<?php echo htmlspecialchars($edit_project['tech'] ?? ''); ?>"
                  placeholder="HTML, CSS, PHP, MySQL">
                <span class="field-hint">Pisahkan dengan koma.</span>
              </div>
              <div class="field">
                <label for="demo_url">URL Demo</label>
                <input type="url" id="demo_url" name="demo_url"
                  value="<?php echo htmlspecialchars($edit_project['demo_url'] ?? ''); ?>"
                  placeholder="https://...">
              </div>
              <div class="field">
                <label for="repo_url">URL Repository</label>
                <input type="url" id="repo_url" name="repo_url"
                  value="<?php echo htmlspecialchars($edit_project['repo_url'] ?? ''); ?>"
                  placeholder="https://github.com/...">
              </div>
              <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status">
                  <option value="draft"      <?php echo ($edit_project['status'] ?? '') === 'draft'      ? 'selected' : ''; ?>>Draft</option>
                  <option value="published"  <?php echo ($edit_project['status'] ?? 'draft') === 'published' ? 'selected' : ''; ?>>Published</option>
                </select>
                <span class="field-hint">Draft tidak tampil di website publik.</span>
              </div>
              <div class="field">
                <label for="featured">Featured</label>
                <select id="featured" name="featured">
                  <option value="0" <?php echo empty($edit_project['featured']) ? 'selected' : ''; ?>>Tidak</option>
                  <option value="1" <?php echo !empty($edit_project['featured']) ? 'selected' : ''; ?>>Ya</option>
                </select>
              </div>
              <div class="field field-full">
                <label for="thumbnail">Thumbnail</label>
                <?php if (!empty($edit_project['thumbnail'])): ?>
                  <img src="../<?php echo htmlspecialchars($edit_project['thumbnail']); ?>"
                       alt="Thumbnail" class="upload-preview">
                <?php endif; ?>
                <input type="file" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/webp">
                <span class="field-hint">JPG, PNG, atau WebP. Maks. 2 MB. Ukuran disarankan: 800×600 px.</span>
              </div>
            </div>

            <div class="form-actions">
              <button type="submit" class="btn btn-primary">
                <?php echo $edit_project ? 'Simpan Perubahan' : 'Tambah Project'; ?>
              </button>
              <a href="projects.php" class="btn btn-ghost">Batal</a>
            </div>
          </form>
        </div>
      </div>

      <?php else: ?>
      <!-- Daftar Projects -->
      <div class="box">
        <div class="box-header">
          <span class="box-title">Daftar Projects (<?php echo count($projects); ?>)</span>
        </div>
        <?php if (empty($projects)): ?>
          <div class="empty-state">
            <p>Belum ada project. Klik "Tambah Project" untuk memulai.</p>
            <a href="projects.php?edit=new" class="btn btn-primary">+ Tambah Project</a>
          </div>
        <?php else: ?>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>#</th>
                  <th>Judul</th>
                  <th>Teknologi</th>
                  <th>Status</th>
                  <th>Featured</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($projects as $i => $project): ?>
                <tr>
                  <td style="color:var(--muted)"><?php echo $i + 1; ?></td>
                  <td><?php echo htmlspecialchars($project['title']); ?></td>
                  <td style="color:var(--muted);font-size:0.8125rem"><?php echo htmlspecialchars($project['tech']); ?></td>
                  <td>
                    <?php if ($project['status'] === 'published'): ?>
                      <span class="badge badge-green">Published</span>
                    <?php else: ?>
                      <span class="badge badge-muted">Draft</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php echo $project['featured'] ? '<span class="badge badge-warning">Featured</span>' : '—'; ?>
                  </td>
                  <td>
                    <div class="td-actions">
                      <a href="projects.php?edit=<?php echo $project['id']; ?>" class="btn btn-ghost btn-sm">Edit</a>
                      <form method="POST" action="projects.php" style="display:inline"
                            onsubmit="return confirm('Hapus project ini?')">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $project['id']; ?>">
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
      <?php endif; ?>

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
