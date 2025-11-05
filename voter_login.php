<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/auth.php';
require_once __DIR__ . '/inc/csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($email && $password && login_user($email, $password)) {
        header('Location: ' . BASE_URL . '/vote.php');
        exit;
    } else {
        $error = 'Email atau password salah.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Masuk • <?= APP_NAME ?></title>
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
        <h2 style="margin:0 0 8px">Masuk</h2>
        <p class="lead">Masukkan email & password.</p>
        <?php if(!empty($error)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post" class="form">
          <?php csrf_field() ?>
          <label>Email</label>
          <input class="input" type="email" name="email" required>
          <label>Password</label>
          <input class="input" name="password" type="password" required>
          <button class="btn btn-primary" type="submit">Masuk</button>
        </form>
        <p class="lead">Belum punya akun? <a href="<?= BASE_URL ?>/register.php">Daftar</a></p>
      </div>
    </div>
  </div>
</body>
</html>
