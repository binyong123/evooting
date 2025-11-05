<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/auth.php';
require_once __DIR__ . '/inc/csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $u = trim($_POST['username'] ?? '');
    $p = trim($_POST['password'] ?? '');
    if ($u && $p && login_admin($u,$p)) {
        header('Location: ' . BASE_URL . '/admin/dashboard.php');
        exit;
    } else {
        $error = 'Login gagal. Periksa username/password.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login Admin • <?= APP_NAME ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>
  <nav class="nav">
    <div class="brand"><img src="<?= BASE_URL ?>/assets/logo.svg" alt="Logo"><span><?= APP_NAME ?></span></div>
    <div class="actions"><a class="btn btn-secondary" href="<?= BASE_URL ?>">Beranda</a></div>
  </nav>
  <div class="container">
    <div class="card" style="max-width:520px;margin:30px auto">
      <div class="card-body">
        <h2 style="margin:0 0 8px">Login Admin</h2>
        <p class="lead">Gunakan akun admin yang dibuat saat instalasi.</p>
        <?php if(!empty($error)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post" class="form">
          <?php csrf_field() ?>
          <label>Username</label>
          <input class="input" name="username" required>
          <label>Password</label>
          <input class="input" name="password" type="password" required>
          <button class="btn btn-primary" type="submit">Masuk</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
