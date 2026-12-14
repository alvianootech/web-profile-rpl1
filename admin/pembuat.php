<?php
// admin/pembuat.php - CRUD Pembuat
require __DIR__ . '/../includes/bootstrap.php';
require_admin();
require __DIR__ . '/partials/layout.php';

$success = null;
$error = null;

$showForm = isset($_GET['edit']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'add' || $action === 'edit') {
            $nama = trim($_POST['nama'] ?? '');
            $peran = trim($_POST['peran'] ?? '');
            $sort_order = (int) ($_POST['sort_order'] ?? 1);
            if ($nama === '') {
                $error = 'Nama wajib diisi.';
            } else {
                $upload = upload_image('foto', 5);
                if ($upload['error']) { $error = $upload['error']; }
                if (!$error) {
                    $fotoLama = '';
                    if ($action === 'edit') {
                        $stmt = $pdo->prepare('SELECT foto FROM pembuat WHERE id=?');
                        $stmt->execute([(int)$_POST['id']]);
                        $fotoLama = $stmt->fetchColumn() ?: '';
                    }
                    $fotoPath = $upload['path'] ?: $fotoLama;
                    try {
                        if ($action === 'add') {
                            $stmt = $pdo->prepare('INSERT INTO pembuat (nama, peran, foto, sort_order) VALUES (?,?,?,?)');
                            $stmt->execute([$nama, $peran, $fotoPath, $sort_order]);
                            flash('success','Pembuat berhasil ditambahkan.');
                        } else {
                            $stmt = $pdo->prepare('UPDATE pembuat SET nama=?, peran=?, foto=?, sort_order=? WHERE id=?');
                            $stmt->execute([$nama, $peran, $fotoPath, $sort_order, (int)$_POST['id']]);
                            flash('success','Pembuat berhasil diperbarui.');
                        }
                    } catch (Throwable) {
                        // DB gagal: file baru dibuang, foto lama tetap utuh.
                        delete_uploaded_file($upload['path']);
                        $error = 'Gagal menyimpan data. Silakan coba lagi.';
                    }
                    if ($error === null) {
                        if ($upload['path'] && $fotoLama && $fotoLama !== $fotoPath) {
                            $dipakaiLain = $pdo->prepare('SELECT COUNT(*) FROM pembuat WHERE foto = ? AND id <> ?');
                            $dipakaiLain->execute([$fotoLama, (int)$_POST['id']]);
                            if (!$dipakaiLain->fetchColumn()) {
                                delete_uploaded_file($fotoLama);
                            }
                        }
                        redirect('pembuat.php');
                    }
                }
            }
        } elseif ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            $stmt = $pdo->prepare('SELECT foto FROM pembuat WHERE id=?');
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            if ($row) {
                $pdo->prepare('DELETE FROM pembuat WHERE id=?')->execute([$id]);
                $dipakaiLain = $pdo->prepare('SELECT COUNT(*) FROM pembuat WHERE foto = ?');
                $dipakaiLain->execute([$row['foto']]);
                if (!$dipakaiLain->fetchColumn()) {
                    delete_uploaded_file($row['foto']);
                }
            }
            flash('success','Pembuat berhasil dihapus.');
            redirect('pembuat.php');
        }
    }
}

$edit = null;
$showForm = isset($_GET['edit']);
if (isset($_GET['edit']) && $_GET['edit'] !== 'new') {
    $stmt = $pdo->prepare('SELECT * FROM pembuat WHERE id=?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}
if ($error && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $showForm = true;
    if (!empty($_POST['id'])) {
        $edit = [
            'id' => (int) $_POST['id'],
            'nama' => $_POST['nama'] ?? '',
            'peran' => $_POST['peran'] ?? '',
            'sort_order' => $_POST['sort_order'] ?? '',
            'foto' => '',
        ];
    }
}

$rows = $pdo->query('SELECT * FROM pembuat ORDER BY sort_order, id')->fetchAll();

admin_head('Pembuat', $error);
?>

<?php if (!$showForm): ?>
  <a href="pembuat.php?edit=new" class="btn btn-primary" style="margin-bottom:16px">+ Tambah Pembuat</a>
<?php endif; ?>

<?php if ($showForm): ?>
  <div class="box">
    <div class="box-header"><span class="box-title"><?php echo $edit ? 'Ubah Pembuat' : 'Tambah Pembuat'; ?></span></div>
    <div class="box-body">
      <form method="POST" action="pembuat.php" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="action" value="<?php echo $edit ? 'edit' : 'add'; ?>">
        <?php if ($edit): ?><input type="hidden" name="id" value="<?php echo (int) $edit['id']; ?>"><?php endif; ?>
        <div class="form-grid form-grid-3">
          <div class="field">
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($edit['nama'] ?? ''); ?>" required>
          </div>
          <div class="field">
            <label for="peran">Peran</label>
            <input type="text" id="peran" name="peran" value="<?php echo htmlspecialchars($edit['peran'] ?? ''); ?>">
          </div>
          <div class="field">
            <label for="sort_order">Urutan</label>
            <input type="number" min="1" id="sort_order" name="sort_order" value="<?php echo htmlspecialchars((string)($edit['sort_order'] ?? '')); ?>" placeholder="Kosongkan = paling akhir">
          </div>
          <div class="field field-full" style="grid-column:1 / -1">
            <label for="foto">Foto</label>
            <input type="file" id="foto" name="foto" accept="image/*">
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="pembuat.php" class="btn btn-ghost">Batal</a>
        </div>
      </form>
    </div>
  </div>
<?php endif; ?>

<div class="box">
  <?php if (!$rows): ?>
    <div class="empty-state"><p>Belum ada pembuat.</p></div>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead><tr><th>#</th><th>Nama</th><th>Peran</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
      <tr>
        <td><?php echo (int) $r['sort_order']; ?></td>
        <td><?php echo htmlspecialchars($r['nama']); ?></td>
        <td><?php echo htmlspecialchars($r['peran'] ?? ''); ?></td>
        <td>
          <div class="td-actions">
            <a href="pembuat.php?edit=<?php echo (int) $r['id']; ?>" class="btn btn-ghost btn-sm">Ubah</a>
            <form method="POST" action="pembuat.php" onsubmit="return confirm('Hapus pembuat ini?')" style="display:inline">
              <?php echo csrf_field(); ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?php echo (int) $r['id']; ?>">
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

<?php admin_foot(); ?>
