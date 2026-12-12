<?php
// admin/login.php
require __DIR__ . '/../includes/bootstrap.php';

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['admin_id'])) {
    redirect('index.php');
}

$error = null;
$adminCount = (int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Token keamanan tidak valid. Silakan coba lagi.';
    } else {
        $username = substr(trim($_POST['username'] ?? ''), 0, 100);
        $password = $_POST['password'] ?? '';
        $wait = login_throttle($pdo, $username);

        if ($wait > 0) {
            $error = 'Terlalu banyak percobaan login. Coba lagi dalam ' . (int) ceil($wait / 60) . ' menit.';
        } else {
            $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = ? LIMIT 1');
            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                login_clear_failures($pdo, $username);
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                redirect('index.php');
            } else {
                login_record_failure($pdo, $username);
                $error = 'Username atau password salah.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Admin</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="login-box">

  <div class="login-logo">
    <img src="../assets/images/Logo-Kelas-RPL-1.jpg" alt="Logo XII RPL 1">
    <span>PANEL XII RPL 1</span>
  </div>

  <h1 class="login-title">Masuk Panel Kelas</h1>
  <p class="login-sub">Kelola konten profil XII RPL 1.</p>

  <?php if ($adminCount === 0): ?>
    <div class="alert alert-error">
      Belum ada akun admin. Atur environment variable <code>ADMIN_USER</code> dan <code>ADMIN_PASS</code>
      (misalnya lewat panel hosting atau <code>SetEnv</code> di <code>.htaccess</code>), lalu muat ulang halaman ini.
    </div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <?php if ($adminCount > 0): ?>
  <form class="login-form" method="POST" action="login.php">
    <?php echo csrf_field(); ?>

    <div class="field">
      <label for="username">Username</label>
      <input
        type="text"
        id="username"
        name="username"
        placeholder="Username admin"
        required
        autocomplete="username"
      >
    </div>

    <div class="field">
      <label for="password">Password</label>
      <div class="password-wrapper">
        <input
          type="password"
          id="password"
          name="password"
          placeholder="••••••••"
          required
          autocomplete="current-password"
        >
        <button type="button" class="password-toggle" id="togglePassword">
          <svg id="eyeIcon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
            <circle cx="12" cy="12" r="3"></circle>
          </svg>
          <svg id="eyeOffIcon" style="display: none;" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
            <line x1="1" y1="1" x2="23" y2="23"></line>
          </svg>
        </button>
      </div>
    </div>

    <button type="submit" class="btn btn-primary btn-full" style="margin-top:0.5rem">
      Masuk
    </button>
  </form>
  <?php endif; ?>

</div>

<script>
document.getElementById('togglePassword')?.addEventListener('click', function(e) {
  e.preventDefault();
  const passwordInput = document.getElementById('password');
  const eyeIcon = document.getElementById('eyeIcon');
  const eyeOffIcon = document.getElementById('eyeOffIcon');
  
  if (passwordInput.type === 'password') {
    passwordInput.type = 'text';
    eyeIcon.style.display = 'none';
    eyeOffIcon.style.display = 'block';
  } else {
    passwordInput.type = 'password';
    eyeIcon.style.display = 'block';
    eyeOffIcon.style.display = 'none';
  }
});
</script>

</body>
</html>