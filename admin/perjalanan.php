<?php
// admin/perjalanan.php - Kelola linimasa "Jejak kelas"
require __DIR__ . '/../includes/bootstrap.php';
require_admin();
require __DIR__ . '/partials/layout.php';

$error = crud_handle($pdo, 'perjalanan', [
    'tahun'      => ['label' => 'Tahun', 'required' => true],
    'judul'      => ['label' => 'Judul', 'required' => true],
    'deskripsi'  => ['label' => 'Deskripsi'],
    'sort_order' => ['int' => true],
], 'perjalanan.php', 'Jejak kelas');

$edit = null;
$showForm = isset($_GET['edit']);
if ($showForm && $_GET['edit'] !== 'new') {
    $stmt = $pdo->prepare('SELECT * FROM perjalanan WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}
if ($error) {
    $showForm = true;
    if (!empty($_POST['id'])) {
        $edit = ['id' => (int) $_POST['id'], 'tahun' => $_POST['tahun'] ?? '', 'judul' => $_POST['judul'] ?? '', 'deskripsi' => $_POST['deskripsi'] ?? '', 'sort_order' => $_POST['sort_order'] ?? ''];
    }
}

$rows = $pdo->query('SELECT * FROM perjalanan ORDER BY sort_order, id')->fetchAll();

admin_head('Jejak Kelas', $error);
?>

      <div class="toolbar">
        <p><?php echo count($rows); ?> catatan perjalanan, tampil sebagai linimasa di halaman Tentang.</p>
        <?php if (!$showForm): ?>
          <a href="perjalanan.php?edit=new" class="btn btn-primary">+ Tambah Catatan</a>
        <?php endif; ?>
      </div>

      <?php if ($showForm): ?>
      <div class="box">
        <div class="box-header"><span class="box-title"><?php echo $edit ? 'Ubah Catatan' : 'Tambah Catatan'; ?></span></div>
        <div class="box-body">
          <form method="POST" action="perjalanan.php">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="<?php echo $edit ? 'edit' : 'add'; ?>">
            <?php if ($edit): ?><input type="hidden" name="id" value="<?php echo (int) $edit['id']; ?>"><?php endif; ?>
            <div class="form-grid form-grid-3">
              <div class="field">
                <label for="tahun">Tahun</label>
                <input type="text" id="tahun" name="tahun" maxlength="20" value="<?php echo e($edit['tahun'] ?? ''); ?>" placeholder="2026" required>
              </div>
              <div class="field">
                <label for="judul">Judul</label>
                <input type="text" id="judul" name="judul" value="<?php echo e($edit['judul'] ?? ''); ?>" required>
              </div>
              <div class="field">
                <label for="sort_order">Urutan</label>
                <input type="number" min="1" id="sort_order" name="sort_order" value="<?php echo e((string) ($edit['sort_order'] ?? '')); ?>" placeholder="Kosongkan = paling akhir">
              </div>
              <div class="field field-full" style="grid-column:1 / -1">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3"><?php echo e($edit['deskripsi'] ?? ''); ?></textarea>
              </div>
            </div>
            <div class="form-actions">
              <button type="submit" class="btn btn-primary">Simpan</button>
              <a href="perjalanan.php" class="btn btn-ghost">Batal</a>
            </div>
          </form>
        </div>
      </div>
      <?php endif; ?>

      <div class="box">
        <?php if (!$rows): ?>
          <div class="empty-state"><p>Belum ada catatan perjalanan.</p></div>
        <?php else: ?>
        <div class="table-wrap">
          <table>
            <thead><tr><th>#</th><th>Tahun</th><th>Judul</th><th></th></tr></thead>
            <tbody>
              <?php foreach ($rows as $r): ?>
              <tr>
                <td><?php echo (int) $r['sort_order']; ?></td>
                <td><span class="badge badge-warning"><?php echo e($r['tahun']); ?></span></td>
                <td>
                  <?php echo e($r['judul']); ?>
                  <?php if (!empty($r['deskripsi'])): ?><span class="cell-sub"><?php echo e($r['deskripsi']); ?></span><?php endif; ?>
                </td>
                <td>
                  <div class="td-actions">
                    <a href="perjalanan.php?edit=<?php echo (int) $r['id']; ?>" class="btn btn-ghost btn-sm">Ubah</a>
                    <form method="POST" action="perjalanan.php" onsubmit="return confirm('Hapus catatan ini?')">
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
