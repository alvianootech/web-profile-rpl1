<?php
// admin/profile.php - Profil kelas: identitas, beranda, wali kelas, statistik
require __DIR__ . '/../includes/bootstrap.php';
require_admin();
require __DIR__ . '/partials/layout.php';

$profile = $pdo->query('SELECT * FROM profile WHERE id = 1')->fetch();
$s = get_settings($pdo);
$error = null;
$heroUpload = ['path' => null, 'error' => null];
$waliUpload = ['path' => null, 'error' => null];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $full_name    = trim($_POST['full_name'] ?? '');
        $display_name = trim($_POST['display_name'] ?? '');
        $role         = trim($_POST['role'] ?? '');
        $tagline      = trim($_POST['tagline'] ?? '');
        $hero_desc    = trim($_POST['hero_desc'] ?? '');
        $about        = trim($_POST['about'] ?? '');

        if ($full_name === '' || $display_name === '') {
            $error = 'Nama lengkap dan nama tampilan wajib diisi.';
        } else {
            $heroUpload = upload_image('photo', 5);
            $waliUpload = upload_image('wali_foto', 5);
            $error = $heroUpload['error'] ?: $waliUpload['error'];
            if ($error) {
                // Jangan tinggalkan berkas yatim bila salah satu unggahan gagal
                delete_uploaded_file($heroUpload['path']);
                delete_uploaded_file($waliUpload['path']);
            }
        }

        if (!$error) {
            $fotoHeroLama = $profile['photo'] ?? '';
            $photoPath = $heroUpload['path'] ?: $fotoHeroLama;

            $fotoWaliLama = $s['wali_foto'] ?? '';
            $waliFoto = $fotoWaliLama;
            if ($waliUpload['path']) {
                $waliFoto = $waliUpload['path'];
            } elseif (!empty($_POST['hapus_wali_foto'])) {
                $waliFoto = '';
            }

            try {
                $pdo->beginTransaction();
                if ($profile) {
                    $stmt = $pdo->prepare('UPDATE profile SET full_name=?, display_name=?, role=?, tagline=?, hero_desc=?, about=?, photo=? WHERE id=1');
                    $stmt->execute([$full_name, $display_name, $role, $tagline, $hero_desc, $about, $photoPath]);
                } else {
                    $stmt = $pdo->prepare('INSERT INTO profile (id, full_name, display_name, role, tagline, hero_desc, about, photo) VALUES (1,?,?,?,?,?,?,?)');
                    $stmt->execute([$full_name, $display_name, $role, $tagline, $hero_desc, $about, $photoPath]);
                }

                set_setting($pdo, 'sekolah', trim($_POST['sekolah'] ?? ''));
                set_setting($pdo, 'angkatan', trim($_POST['angkatan'] ?? ''));
                set_setting($pdo, 'wali_nama', trim($_POST['wali_nama'] ?? ''));
                set_setting($pdo, 'wali_peran', trim($_POST['wali_peran'] ?? '') ?: 'Wali Kelas');
                set_setting($pdo, 'wali_keterangan', trim($_POST['wali_keterangan'] ?? ''));
                set_setting($pdo, 'wali_foto', $waliFoto);
                set_setting($pdo, 'stat_guru', (string) max(0, (int) ($_POST['stat_guru'] ?? 0)));
                set_setting($pdo, 'stat_kegiatan', (string) max(0, (int) ($_POST['stat_kegiatan'] ?? 0)));
                $pdo->commit();
            } catch (Throwable) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                // DB gagal: file baru dibuang, foto lama tetap utuh.
                delete_uploaded_file($heroUpload['path']);
                delete_uploaded_file($waliUpload['path']);
                $error = 'Gagal menyimpan data. Silakan coba lagi.';
            }

            if ($error === null) {
                // DB ter-commit: foto lama yang terganti/dihapus kini dibuang dari disk.
                if ($heroUpload['path'] && $fotoHeroLama && $fotoHeroLama !== $photoPath) {
                    delete_uploaded_file($fotoHeroLama);
                }
                if ($fotoWaliLama && $fotoWaliLama !== $waliFoto) {
                    delete_uploaded_file($fotoWaliLama);
                }
                flash('success', 'Profil kelas berhasil disimpan.');
                redirect('profile.php');
            }
        }

        // Gagal: tampilkan kembali isian yang baru diketik
        $profile = array_merge($profile ?: [], compact('full_name', 'display_name', 'role', 'tagline', 'hero_desc', 'about'));
        foreach (['sekolah', 'angkatan', 'wali_nama', 'wali_peran', 'wali_keterangan', 'stat_guru', 'stat_kegiatan'] as $k) {
            $s[$k] = trim($_POST[$k] ?? '');
        }
    }
}

$profile = $profile ?: ['full_name' => '', 'display_name' => '', 'role' => '', 'tagline' => '', 'hero_desc' => '', 'about' => '', 'photo' => ''];
$jumlahSiswa = (int) $pdo->query('SELECT COUNT(*) FROM siswa')->fetchColumn();

admin_head('Profil Kelas', $error);
?>

      <form method="POST" action="profile.php" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>

        <div class="box">
          <div class="box-header"><span class="box-title">Identitas Kelas</span></div>
          <div class="box-body">
            <div class="form-grid">
              <div class="field">
                <label for="full_name">Nama Lengkap Kelas</label>
                <input type="text" id="full_name" name="full_name" value="<?php echo e($profile['full_name']); ?>" required>
              </div>
              <div class="field">
                <label for="display_name">Nama Tampilan</label>
                <input type="text" id="display_name" name="display_name" value="<?php echo e($profile['display_name']); ?>" required>
                <span class="field-hint">Tampil di judul beranda dan footer, contoh: XII RPL 1.</span>
              </div>
              <div class="field">
                <label for="sekolah">Sekolah</label>
                <input type="text" id="sekolah" name="sekolah" value="<?php echo e($s['sekolah'] ?? ''); ?>" placeholder="SMK Negeri 1 Pacitan">
              </div>
              <div class="field">
                <label for="angkatan">Angkatan</label>
                <input type="text" id="angkatan" name="angkatan" value="<?php echo e($s['angkatan'] ?? ''); ?>" placeholder="2024">
              </div>
              <div class="field">
                <label for="role">Jurusan / Bidang</label>
                <input type="text" id="role" name="role" value="<?php echo e($profile['role']); ?>" placeholder="Rekayasa Perangkat Lunak">
              </div>
              <div class="field">
                <label for="tagline">Slogan Kelas</label>
                <input type="text" id="tagline" name="tagline" value="<?php echo e($profile['tagline']); ?>" placeholder="Belajar, berkarya, dan tumbuh bersama.">
              </div>
            </div>
          </div>
        </div>

        <div class="box">
          <div class="box-header"><span class="box-title">Beranda &amp; Tentang</span></div>
          <div class="box-body">
            <div class="form-grid">
              <div class="field field-full">
                <label for="hero_desc">Pengantar Beranda</label>
                <textarea id="hero_desc" name="hero_desc" rows="3"><?php echo e($profile['hero_desc']); ?></textarea>
                <span class="field-hint">Kalimat sambutan di bawah judul pada halaman beranda.</span>
              </div>
              <div class="field field-full">
                <label for="about">Deskripsi Kelas</label>
                <textarea id="about" name="about" rows="4"><?php echo e($profile['about']); ?></textarea>
                <span class="field-hint">Tampil sebagai paragraf pembuka di halaman Tentang.</span>
              </div>
              <div class="field field-full">
                <label>Foto Utama (beranda &amp; Tentang)</label>
                <?php if (!empty($profile['photo'])): ?>
                  <img src="../<?php echo e($profile['photo']); ?>" alt="Foto utama saat ini" class="upload-preview upload-preview-wide">
                <?php endif; ?>
                <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
                <span class="field-hint">JPG, PNG, atau WebP. Maks. 5 MB. Kosongkan jika tidak ingin mengganti.</span>
              </div>
            </div>
          </div>
        </div>

        <div class="box">
          <div class="box-header"><span class="box-title">Wali Kelas</span></div>
          <div class="box-body">
            <div class="form-grid">
              <div class="field">
                <label for="wali_nama">Nama Wali Kelas</label>
                <input type="text" id="wali_nama" name="wali_nama" value="<?php echo e($s['wali_nama'] ?? ''); ?>">
              </div>
              <div class="field">
                <label for="wali_peran">Peran</label>
                <input type="text" id="wali_peran" name="wali_peran" value="<?php echo e($s['wali_peran'] ?? 'Wali Kelas'); ?>">
              </div>
              <div class="field field-full">
                <label for="wali_keterangan">Keterangan</label>
                <textarea id="wali_keterangan" name="wali_keterangan" rows="2"><?php echo e($s['wali_keterangan'] ?? ''); ?></textarea>
              </div>
              <div class="field field-full">
                <label>Foto Wali Kelas</label>
                <?php if (!empty($s['wali_foto'])): ?>
                  <img src="../<?php echo e($s['wali_foto']); ?>" alt="Foto wali kelas saat ini" class="upload-preview">
                <?php endif; ?>
                <input type="file" id="wali_foto" name="wali_foto" accept="image/jpeg,image/png,image/webp">
                <?php if (!empty($s['wali_foto'])): ?>
                  <label class="check-row"><input type="checkbox" name="hapus_wali_foto" value="1"> Hapus foto saat ini</label>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>

        <div class="box">
          <div class="box-header"><span class="box-title">Statistik Beranda</span></div>
          <div class="box-body">
            <div class="form-grid form-grid-3">
              <div class="field">
                <label>Jumlah Siswa</label>
                <input type="text" value="<?php echo $jumlahSiswa; ?> (otomatis dari daftar Anggota)" disabled>
              </div>
              <div class="field">
                <label for="stat_guru">Jumlah Wali Kelas</label>
                <input type="number" min="0" id="stat_guru" name="stat_guru" value="<?php echo e($s['stat_guru'] ?? '1'); ?>">
              </div>
              <div class="field">
                <label for="stat_kegiatan">Jumlah Kegiatan</label>
                <input type="number" min="0" id="stat_kegiatan" name="stat_kegiatan" value="<?php echo e($s['stat_kegiatan'] ?? '0'); ?>">
              </div>
            </div>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
          <a href="index.php" class="btn btn-ghost">Batal</a>
        </div>
      </form>

<?php admin_foot(); ?>
