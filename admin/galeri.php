<?php
// admin/galeri.php - Kelola foto galeri kegiatan
require __DIR__ . '/../includes/bootstrap.php';
require_admin();
require __DIR__ . '/partials/layout.php';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $action = $_POST['action'] ?? '';
        $id = (int) ($_POST['id'] ?? 0);

        if ($action === 'delete') {
            $stmt = $pdo->prepare('SELECT foto FROM galeri WHERE id = ?');
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            if ($row) {
                $pdo->prepare('DELETE FROM galeri WHERE id = ?')->execute([$id]);
                // Berkas contoh bawaan (assets/images/...) tidak pernah dihapus dari disk
                $dipakaiLain = $pdo->prepare('SELECT COUNT(*) FROM galeri WHERE foto = ?');
                $dipakaiLain->execute([$row['foto']]);
                if (!$dipakaiLain->fetchColumn()) {
                    delete_uploaded_file($row['foto']);
                }
            }
            flash('success', 'Foto berhasil dihapus.');
            redirect('galeri.php');
        }

        if ($action === 'add' || $action === 'edit') {
            $kategori = trim($_POST['kategori'] ?? '');
            $judul = trim($_POST['judul'] ?? '');
            $sort = (int) ($_POST['sort_order'] ?? 0);

            $existing = null;
            if ($action === 'edit') {
                $stmt = $pdo->prepare('SELECT * FROM galeri WHERE id = ?');
                $stmt->execute([$id]);
                $existing = $stmt->fetch() ?: null;
            }

            if ($kategori === '' || $judul === '') {
                $error = 'Kategori dan judul foto wajib diisi.';
            } elseif ($action === 'edit' && !$existing) {
                $error = 'Foto tidak ditemukan.';
            } else {
                $upload = upload_image('foto', 5);
                if ($upload['error']) {
                    $error = $upload['error'];
                } elseif ($action === 'add' && !$upload['path']) {
                    $error = 'Pilih foto yang akan diunggah.';
                } else {
                    $fotoLama = $existing['foto'] ?? '';
                    $foto = $fotoLama;
                    if ($upload['path']) {
                        $foto = $upload['path'];
                    }
                    if ($sort <= 0) {
                        $sort = $existing['sort_order'] ?? next_sort_order($pdo, 'galeri');
                    }

                    try {
                        if ($action === 'add') {
                            $pdo->prepare('INSERT INTO galeri (kategori, judul, foto, sort_order) VALUES (?,?,?,?)')
                                ->execute([$kategori, $judul, $foto, $sort]);
                            flash('success', 'Foto berhasil ditambahkan.');
                        } else {
                            $pdo->prepare('UPDATE galeri SET kategori=?, judul=?, foto=?, sort_order=? WHERE id=?')
                                ->execute([$kategori, $judul, $foto, $sort, $id]);
                            flash('success', 'Foto berhasil diperbarui.');
                        }
                    } catch (Throwable) {
                        // DB gagal: file baru dibuang, foto lama tetap utuh.
                        delete_uploaded_file($upload['path']);
                        $error = 'Gagal menyimpan data. Silakan coba lagi.';
                    }

                    if ($error === null) {
                        // DB berhasil: foto lama yang terganti kini boleh dihapus.
                        if ($upload['path'] && $fotoLama && $fotoLama !== $foto) {
                            $dipakaiLain = $pdo->prepare('SELECT COUNT(*) FROM galeri WHERE foto = ? AND id <> ?');
                            $dipakaiLain->execute([$fotoLama, $id]);
                            if (!$dipakaiLain->fetchColumn()) {
                                delete_uploaded_file($fotoLama);
                            }
                        }
                        redirect('galeri.php');
                    }
                }
            }
        }
    }
}

$edit = null;
$showForm = isset($_GET['edit']);
if ($showForm && $_GET['edit'] !== 'new') {
    $stmt = $pdo->prepare('SELECT * FROM galeri WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}
if ($error && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $showForm = true;
    if (!empty($_POST['id'])) {
        $edit = [
            'id' => (int) $_POST['id'],
            'kategori' => $_POST['kategori'] ?? '',
            'judul' => $_POST['judul'] ?? '',
            'foto' => '',
            'sort_order' => $_POST['sort_order'] ?? '',
        ];
    }
}

$rows = $pdo->query('SELECT * FROM galeri ORDER BY sort_order, id')->fetchAll();
$kategoriAda = $pdo->query('SELECT DISTINCT kategori FROM galeri ORDER BY kategori')->fetchAll(PDO::FETCH_COLUMN);

admin_head('Galeri', $error);
?>

      <div class="toolbar">
        <p><?php echo count($rows); ?> foto. Tiga foto pertama tampil di beranda; halaman Galeri dikelompokkan per kategori.</p>
        <?php if (!$showForm): ?>
          <a href="galeri.php?edit=new" class="btn btn-primary">+ Tambah Foto</a>
        <?php endif; ?>
      </div>

      <?php if ($showForm): ?>
      <div class="box">
        <div class="box-header">
          <span class="box-title"><?php echo $edit ? 'Ubah Foto' : 'Tambah Foto'; ?></span>
        </div>
        <div class="box-body">
          <form method="POST" action="galeri.php" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="<?php echo $edit ? 'edit' : 'add'; ?>">
            <?php if ($edit): ?><input type="hidden" name="id" value="<?php echo (int) $edit['id']; ?>"><?php endif; ?>

            <div class="form-grid">
              <div class="field">
                <label for="judul">Judul Foto</label>
                <input type="text" id="judul" name="judul" value="<?php echo e($edit['judul'] ?? ''); ?>" required>
              </div>
              <div class="field">
                <label for="kategori">Kategori</label>
                <input type="text" id="kategori" name="kategori" list="daftar-kategori" value="<?php echo e($edit['kategori'] ?? ''); ?>" placeholder="Kegiatan Kelas" required>
                <datalist id="daftar-kategori">
                  <?php foreach ($kategoriAda as $k): ?><option value="<?php echo e($k); ?>"><?php endforeach; ?>
                </datalist>
                <span class="field-hint">Pilih kategori yang ada atau ketik baru untuk membuat album baru.</span>
              </div>
              <div class="field">
                <label for="sort_order">Urutan</label>
                <input type="number" min="1" id="sort_order" name="sort_order" value="<?php echo e((string) ($edit['sort_order'] ?? '')); ?>" placeholder="Kosongkan = paling akhir">
              </div>
              <div class="field">
                <label for="foto">Foto<?php echo $edit ? '' : ' (wajib)'; ?></label>
                <?php if (!empty($edit['foto'])): ?>
                  <img src="../<?php echo e($edit['foto']); ?>" alt="Foto saat ini" class="upload-preview upload-preview-wide">
                <?php endif; ?>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" <?php echo $edit ? '' : 'required'; ?>>
                <span class="field-hint">JPG, PNG, atau WebP. Maks. 5 MB.<?php echo $edit ? ' Kosongkan jika tidak ingin mengganti.' : ''; ?></span>
              </div>
            </div>

            <div class="form-actions">
              <button type="submit" class="btn btn-primary">Simpan</button>
              <a href="galeri.php" class="btn btn-ghost">Batal</a>
            </div>
          </form>
        </div>
      </div>
      <?php endif; ?>

      <div class="box">
        <?php if (!$rows): ?>
          <div class="empty-state">
            <p>Galeri masih kosong.</p>
            <a href="galeri.php?edit=new" class="btn btn-primary">+ Tambah Foto</a>
          </div>
        <?php else: ?>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>#</th><th>Foto</th><th>Judul</th><th>Kategori</th><th></th></tr>
            </thead>
            <tbody>
              <?php foreach ($rows as $r): ?>
              <tr>
                <td><?php echo (int) $r['sort_order']; ?></td>
                <td><?php echo admin_thumb($r['foto'], $r['judul']); ?></td>
                <td><?php echo e($r['judul']); ?></td>
                <td><span class="badge badge-muted"><?php echo e($r['kategori']); ?></span></td>
                <td>
                  <div class="td-actions">
                    <a href="galeri.php?edit=<?php echo (int) $r['id']; ?>" class="btn btn-ghost btn-sm">Ubah</a>
                    <form method="POST" action="galeri.php" onsubmit="return confirm('Hapus foto ini dari galeri?')">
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
