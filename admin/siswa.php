<?php
// admin/siswa.php - Kelola anggota kelas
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
            $stmt = $pdo->prepare('SELECT foto FROM siswa WHERE id = ?');
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            if ($row) {
                $pdo->prepare('DELETE FROM siswa WHERE id = ?')->execute([$id]);
                $dipakaiLain = $pdo->prepare('SELECT COUNT(*) FROM siswa WHERE foto = ?');
                $dipakaiLain->execute([$row['foto']]);
                if (!$dipakaiLain->fetchColumn()) {
                    delete_uploaded_file($row['foto']);
                }
            }
            flash('success', 'Anggota berhasil dihapus.');
            redirect('siswa.php');
        }

        if ($action === 'add' || $action === 'edit') {
            $nama = trim($_POST['nama'] ?? '');
            $jabatan = trim($_POST['jabatan'] ?? '') ?: 'Anggota';
            $deskripsi = trim($_POST['deskripsi_singkat'] ?? '');
            $tentangSaya = trim($_POST['tentang_saya'] ?? '');
            $sosmedRaw = trim($_POST['sosmed'] ?? '');
            $sosmed = null;
            $sort = (int) ($_POST['sort_order'] ?? 0);

            $existing = null;
            if ($action === 'edit') {
                $stmt = $pdo->prepare('SELECT * FROM siswa WHERE id = ?');
                $stmt->execute([$id]);
                $existing = $stmt->fetch() ?: null;
            }

            if ($sosmedRaw !== '') {
                $decodedSosmed = json_decode($sosmedRaw);
                if (!is_object($decodedSosmed)) {
                    $error = 'Media sosial harus berupa objek JSON berisi nama platform dan URL.';
                } else {
                    foreach ($decodedSosmed as $url) {
                        $scheme = is_string($url) ? parse_url($url, PHP_URL_SCHEME) : null;
                        if (!is_string($url) || !filter_var($url, FILTER_VALIDATE_URL) || !in_array(strtolower((string) $scheme), ['http', 'https'], true)) {
                            $error = 'Setiap URL media sosial harus berupa URL HTTP atau HTTPS yang valid.';
                            break;
                        }
                    }
                    if ($error === null) {
                        $sosmed = json_encode($decodedSosmed, JSON_UNESCAPED_SLASHES);
                    }
                }
            }

            if ($nama === '') {
                $error = 'Nama anggota wajib diisi.';
            } elseif ($action === 'edit' && !$existing) {
                $error = 'Data anggota tidak ditemukan.';
            } elseif ($error === null) {
                $upload = upload_image('foto', 5);
                if ($upload['error']) {
                    $error = $upload['error'];
                } else {
                    $fotoLama = $existing['foto'] ?? '';
                    $foto = $fotoLama;
                    if ($upload['path']) {
                        $foto = $upload['path'];
                    } elseif (!empty($_POST['hapus_foto'])) {
                        $foto = '';
                    }
                    if ($sort <= 0) {
                        $sort = $existing['sort_order'] ?? next_sort_order($pdo, 'siswa');
                    }

                    try {
                        if ($action === 'add') {
                            $pdo->prepare('INSERT INTO siswa (nama, jabatan, deskripsi_singkat, tentang_saya, foto, sosmed, sort_order) VALUES (?,?,?,?,?,?,?)')
                                ->execute([$nama, $jabatan, $deskripsi, $tentangSaya, $foto, $sosmed, $sort]);
                            flash('success', 'Anggota berhasil ditambahkan.');
                        } else {
                            $pdo->prepare('UPDATE siswa SET nama=?, jabatan=?, deskripsi_singkat=?, tentang_saya=?, foto=?, sosmed=?, sort_order=? WHERE id=?')
                                ->execute([$nama, $jabatan, $deskripsi, $tentangSaya, $foto, $sosmed, $sort, $id]);
                            flash('success', 'Anggota berhasil diperbarui.');
                        }
                    } catch (Throwable) {
                        // DB gagal: file baru dibuang, foto lama tetap utuh.
                        delete_uploaded_file($upload['path']);
                        $error = 'Gagal menyimpan data. Silakan coba lagi.';
                    }

                    if ($error === null) {
                        // DB berhasil: foto lama yang terganti kini boleh dihapus.
                        if ($fotoLama && $fotoLama !== $foto) {
                            $dipakaiLain = $pdo->prepare('SELECT COUNT(*) FROM siswa WHERE foto = ? AND id <> ?');
                            $dipakaiLain->execute([$fotoLama, $id]);
                            if (!$dipakaiLain->fetchColumn()) {
                                delete_uploaded_file($fotoLama);
                            }
                        }
                        redirect('siswa.php');
                    }
                }
            }
        }
    }
}

$edit = null;
$showForm = isset($_GET['edit']);
if ($showForm && $_GET['edit'] !== 'new') {
    $stmt = $pdo->prepare('SELECT * FROM siswa WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}
// Setelah gagal simpan, tetap tampilkan form dengan isian terakhir
if ($error && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $showForm = true;
    $edit = [
        'id' => (int) ($_POST['id'] ?? 0),
        'nama' => $_POST['nama'] ?? '',
        'jabatan' => $_POST['jabatan'] ?? 'Anggota',
        'deskripsi_singkat' => $_POST['deskripsi_singkat'] ?? '',
        'tentang_saya' => $_POST['tentang_saya'] ?? '',
        'sosmed' => $_POST['sosmed'] ?? '',
        'foto' => '',
        'sort_order' => $_POST['sort_order'] ?? '',
    ];
    if (empty($edit['id'])) {
        $edit = null;
    }
}

$rows = $pdo->query('SELECT * FROM siswa ORDER BY sort_order, id')->fetchAll();
$sosmedInput = $_POST['sosmed'] ?? '';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && !empty($edit['sosmed'])) {
    $decodedSosmed = json_decode($edit['sosmed'], true);
    if (is_array($decodedSosmed)) {
        $sosmedInput = json_encode($decodedSosmed, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) ?: '';
    }
}

admin_head('Anggota Kelas', $error);
?>

      <div class="toolbar">
        <p><?php echo count($rows); ?> anggota. Urutan di website mengikuti kolom urutan.</p>
        <div class="box-actions">
          <input type="search" class="search-input" id="cari" placeholder="Cari nama atau jabatan" autocomplete="off">
          <?php if (!$showForm): ?>
            <a href="siswa.php?edit=new" class="btn btn-primary">+ Tambah Anggota</a>
          <?php endif; ?>
        </div>
      </div>

      <?php if ($showForm): ?>
      <div class="box">
        <div class="box-header">
          <span class="box-title"><?php echo $edit ? 'Ubah Anggota' : 'Tambah Anggota'; ?></span>
        </div>
        <div class="box-body">
          <form method="POST" action="siswa.php" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="<?php echo $edit ? 'edit' : 'add'; ?>">
            <?php if ($edit): ?><input type="hidden" name="id" value="<?php echo (int) $edit['id']; ?>"><?php endif; ?>

            <div class="form-grid">
              <div class="field">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="<?php echo e($edit['nama'] ?? ''); ?>" required>
              </div>
              <div class="field">
                <label for="jabatan">Jabatan</label>
                <input type="text" id="jabatan" name="jabatan" list="daftar-jabatan" value="<?php echo e($edit['jabatan'] ?? 'Anggota'); ?>">
                <datalist id="daftar-jabatan">
                  <option value="Ketua Kelas"><option value="Wakil Ketua"><option value="Sekretaris"><option value="Bendahara"><option value="Anggota">
                </datalist>
              </div>
              <div class="field field-full">
                <label for="deskripsi_singkat">Deskripsi Singkat</label>
                <input type="text" id="deskripsi_singkat" name="deskripsi_singkat" maxlength="255" value="<?php echo e($edit['deskripsi_singkat'] ?? ''); ?>" placeholder="Anggota XII RPL 1.">
              </div>
              <div class="field field-full">
                <label for="tentang_saya">Tentang Saya</label>
                <textarea id="tentang_saya" name="tentang_saya" rows="4"><?php echo e($edit['tentang_saya'] ?? ''); ?></textarea>
              </div>
              <div class="field field-full">
                <label for="sosmed">Media Sosial (JSON)</label>
                <textarea id="sosmed" name="sosmed" rows="4" placeholder='{"instagram":"https://instagram.com/username"}'><?php echo e($sosmedInput); ?></textarea>
                <span class="field-hint">Opsional. Isi objek JSON dengan URL HTTP atau HTTPS, misalnya {"instagram":"https://instagram.com/username"}.</span>
              </div>
              <div class="field">
                <label for="sort_order">Urutan</label>
                <input type="number" min="1" id="sort_order" name="sort_order" value="<?php echo e((string) ($edit['sort_order'] ?? '')); ?>" placeholder="Kosongkan = paling akhir">
              </div>
              <div class="field">
                <label for="foto">Foto</label>
                <?php if (!empty($edit['foto'])): ?>
                  <img src="../<?php echo e($edit['foto']); ?>" alt="Foto saat ini" class="upload-preview">
                <?php endif; ?>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
                <span class="field-hint">JPG, PNG, atau WebP. Maks. 5 MB.</span>
                <?php if (!empty($edit['foto'])): ?>
                  <label class="check-row"><input type="checkbox" name="hapus_foto" value="1"> Hapus foto saat ini</label>
                <?php endif; ?>
              </div>
            </div>

            <div class="form-actions">
              <button type="submit" class="btn btn-primary">Simpan</button>
              <a href="siswa.php" class="btn btn-ghost">Batal</a>
            </div>
          </form>
        </div>
      </div>
      <?php endif; ?>

      <div class="box">
        <?php if (!$rows): ?>
          <div class="empty-state">
            <p>Belum ada anggota.</p>
            <a href="siswa.php?edit=new" class="btn btn-primary">+ Tambah Anggota</a>
          </div>
        <?php else: ?>
        <div class="table-wrap">
          <table id="tabel">
            <thead>
              <tr><th>#</th><th>Foto</th><th>Nama</th><th>Jabatan</th><th></th></tr>
            </thead>
            <tbody>
              <?php foreach ($rows as $r): ?>
              <tr data-cari="<?php echo e(strtolower($r['nama'] . ' ' . $r['jabatan'])); ?>">
                <td><?php echo (int) $r['sort_order']; ?></td>
                <td><?php echo admin_thumb($r['foto'], $r['nama']); ?></td>
                <td>
                  <?php echo e($r['nama']); ?>
                  <?php if (!empty($r['deskripsi_singkat'])): ?><span class="cell-sub"><?php echo e($r['deskripsi_singkat']); ?></span><?php endif; ?>
                </td>
                <td><span class="badge <?php echo $r['jabatan'] === 'Anggota' ? 'badge-muted' : 'badge-green'; ?>"><?php echo e($r['jabatan']); ?></span></td>
                <td>
                  <div class="td-actions">
                    <a href="siswa.php?edit=<?php echo (int) $r['id']; ?>" class="btn btn-ghost btn-sm">Ubah</a>
                    <form method="POST" action="siswa.php" onsubmit="return confirm('Hapus <?php echo e(addslashes($r['nama'])); ?>?')">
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

<script>
(function () {
  var cari = document.getElementById('cari');
  var rows = document.querySelectorAll('#tabel tbody tr');
  if (!cari) return;
  cari.addEventListener('input', function () {
    var q = cari.value.trim().toLowerCase();
    rows.forEach(function (tr) { tr.hidden = q && tr.dataset.cari.indexOf(q) === -1; });
  });
})();
</script>

<?php admin_foot(); ?>
