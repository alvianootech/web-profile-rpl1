<?php
// admin/login.php
require __DIR__ . '/../includes/bootstrap.php';

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['admin_id'])) {
    redirect('index.php');
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Token keamanan tidak valid. Silakan coba lagi.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            redirect('index.php');
        } else {
            $error = 'Username atau password salah.';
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

  <?php if ($error): ?>
    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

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
      <input
        type="password"
        id="password"
        name="password"
        placeholder="••••••••"
        required
        autocomplete="current-password"
      >
    </div>

    <button type="submit" class="btn btn-primary btn-full" style="margin-top:0.5rem">
      Masuk
    </button>
  </form>

</div>

</body>
</html>