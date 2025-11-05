<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/auth.php';
require_once __DIR__ . '/inc/csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $res = register_user($name, $email, $password);
    if ($res === true) {
        header('Location: ' . BASE_URL . '/vote.php');
        exit;
    } else {
        $error = $res;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Daftar • <?= APP_NAME ?></title>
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
        <h2 style="margin:0 0 8px">Buat Akun</h2>
        <p class="lead">Gunakan email yang aktif. Password minimal 6 karakter.</p>
        <?php if(!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" class="form">
          <?php csrf_field() ?>
          <label>Nama Lengkap</label>
          <input class="input" name="name" required>
          <label>Email</label>
          <input class="input" type="email" name="email" required>
          <label>Password</label>
          <input class="input" type="password" name="password" minlength="6" required>
          <button class="btn btn-primary" type="submit">Daftar</button>
        </form>
        <p class="lead">Sudah punya akun? <a href="<?= BASE_URL ?>/voter_login.php">Masuk</a></p>
      </div>
    </div>
  </div>
</body>
</html>
