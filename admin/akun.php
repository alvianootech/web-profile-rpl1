<?php
// admin/akun.php - Ganti username dan password admin
require __DIR__ . '/../includes/bootstrap.php';
require_admin();
require __DIR__ . '/partials/layout.php';

$error = null;

$stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE id = ?');
$stmt->execute([$_SESSION['admin_id']]);
$admin = $stmt->fetch();
if (!$admin) {
    destroy_session();
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $current  = $_POST['current_password'] ?? '';
        $new      = $_POST['new_password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if (!password_verify($current, $admin['password_hash'])) {
            $error = 'Password saat ini salah.';
        } elseif ($new === '' && password_verify('admin123', $admin['password_hash'])) {
            $error = 'Anda wajib mengganti password bawaan.';
        } elseif ($username === '' || strlen($username) > 100) {
            $error = 'Username wajib diisi (maksimal 100 karakter).';
        } elseif ($new !== '' && strlen($new) < 8) {
            $error = 'Password baru minimal 8 karakter.';
        } elseif ($new !== $confirm) {
            $error = 'Konfirmasi password baru tidak cocok.';
        } else {
            $dupe = $pdo->prepare('SELECT COUNT(*) FROM admins WHERE username = ? AND id <> ?');
            $dupe->execute([$username, $admin['id']]);
            if ($dupe->fetchColumn()) {
                $error = 'Username sudah dipakai.';
            } else {
                $hash = $new !== '' ? password_hash($new, PASSWORD_DEFAULT) : $admin['password_hash'];
                $pdo->prepare('UPDATE admins SET username = ?, password_hash = ? WHERE id = ?')
                    ->execute([$username, $hash, $admin['id']]);
                $_SESSION['admin_username'] = $username;
                session_regenerate_id(true);
                flash('success', 'Akun berhasil diperbarui.');
                redirect('akun.php');
            }
        }
    }
}

admin_head('Akun Admin', $error);
$isDefaultPassword = password_verify('admin123', $admin['password_hash']);
?>

      <?php if ($isDefaultPassword): ?>
        <div class="alert alert-error" style="max-width:640px">Password masih bawaan. Ganti sekarang sebelum bisa memakai panel lain.</div>
      <?php endif; ?>
      <div class="box" style="max-width:640px">
        <div class="box-header"><span class="box-title">Username &amp; Password</span></div>
        <div class="box-body">
          <form method="POST" action="akun.php" autocomplete="off">
            <?php echo csrf_field(); ?>
            <div class="form-grid">
              <div class="field field-full">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo e($_POST['username'] ?? $admin['username']); ?>" required autocomplete="username">
              </div>
              <div class="field field-full">
                <label for="new_password">Password Baru</label>
                <input type="password" id="new_password" name="new_password" minlength="8" autocomplete="new-password">
                <span class="field-hint">Minimal 8 karakter. Kosongkan jika hanya ingin mengganti username.</span>
              </div>
              <div class="field field-full">
                <label for="confirm_password">Ulangi Password Baru</label>
                <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password">
              </div>
              <div class="field field-full">
                <label for="current_password">Password Saat Ini</label>
                <input type="password" id="current_password" name="current_password" required autocomplete="current-password">
                <span class="field-hint">Diperlukan untuk menyimpan perubahan apa pun.</span>
              </div>
            </div>
            <div class="form-actions">
              <button type="submit" class="btn btn-primary">Simpan</button>
              <a href="index.php" class="btn btn-ghost">Batal</a>
            </div>
          </form>
        </div>
      </div>

<?php admin_foot(); ?>
