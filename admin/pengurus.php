<?php
// admin/pengurus.php — Kelola pengurus kelas
require __DIR__ . '/../includes/bootstrap.php';
require_admin();
require __DIR__ . '/partials/layout.php';

$error = crud_handle($pdo, 'pengurus', [
    'nama'       => ['label' => 'Nama', 'required' => true],
    'jabatan'    => ['label' => 'Jabatan', 'required' => true],
    'sort_order' => ['int' => true],
], 'pengurus.php', 'Pengurus');

$edit = null;
$showForm = isset($_GET['edit']);
if ($showForm && $_GET['edit'] !== 'new') {
    $stmt = $pdo->prepare('SELECT * FROM pengurus WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}
if ($error) {
    $showForm = true;
    if (!empty($_POST['id'])) {
        $edit = ['id' => (int) $_POST['id'], 'nama' => $_POST['nama'] ?? '', 'jabatan' => $_POST['jabatan'] ?? '', 'sort_order' => $_POST['sort_order'] ?? ''];
    }
}

$rows = $pdo->query('SELECT * FROM pengurus ORDER BY sort_order, id')->fetchAll();

admin_head('Pengurus Kelas', $error);
?>

      <div class="toolbar">
        <p><?php echo count($rows); ?> pengurus, tampil di halaman Tentang.</p>
        <?php if (!$showForm): ?>
          <a href="pengurus.php?edit=new" class="btn btn-primary">+ Tambah Pengurus</a>
        <?php endif; ?>
      </div>

      <?php if ($showForm): ?>
      <div class="box">
        <div class="box-header"><span class="box-title"><?php echo $edit ? 'Ubah Pengurus' : 'Tambah Pengurus'; ?></span></div>
        <div class="box-body">
          <form method="POST" action="pengurus.php">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="<?php echo $edit ? 'edit' : 'add'; ?>">
            <?php if ($edit): ?><input type="hidden" name="id" value="<?php echo (int) $edit['id']; ?>"><?php endif; ?>
            <div class="form-grid form-grid-3">
              <div class="field">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="<?php echo e($edit['nama'] ?? ''); ?>" required>
              </div>
              <div class="field">
                <label for="jabatan">Jabatan</label>
                <input type="text" id="jabatan" name="jabatan" list="daftar-jabatan" value="<?php echo e($edit['jabatan'] ?? ''); ?>" required>
                <datalist id="daftar-jabatan">
                  <option value="Ketua Kelas"><option value="Wakil Ketua"><option value="Sekretaris"><option value="Bendahara">
                </datalist>
              </div>
              <div class="field">
                <label for="sort_order">Urutan</label>
                <input type="number" min="1" id="sort_order" name="sort_order" value="<?php echo e((string) ($edit['sort_order'] ?? '')); ?>" placeholder="Kosongkan = paling akhir">
              </div>
            </div>
            <div class="form-actions">
              <button type="submit" class="btn btn-primary">Simpan</button>
              <a href="pengurus.php" class="btn btn-ghost">Batal</a>
            </div>
          </form>
        </div>
      </div>
      <?php endif; ?>

      <div class="box">
        <?php if (!$rows): ?>
          <div class="empty-state"><p>Belum ada pengurus.</p></div>
        <?php else: ?>
        <div class="table-wrap">
          <table>
            <thead><tr><th>#</th><th>Nama</th><th>Jabatan</th><th></th></tr></thead>
            <tbody>
              <?php foreach ($rows as $r): ?>
              <tr>
                <td><?php echo (int) $r['sort_order']; ?></td>
                <td><?php echo e($r['nama']); ?></td>
                <td><span class="badge badge-green"><?php echo e($r['jabatan']); ?></span></td>
                <td>
                  <div class="td-actions">
                    <a href="pengurus.php?edit=<?php echo (int) $r['id']; ?>" class="btn btn-ghost btn-sm">Ubah</a>
                    <form method="POST" action="pengurus.php" onsubmit="return confirm('Hapus pengurus ini?')">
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
