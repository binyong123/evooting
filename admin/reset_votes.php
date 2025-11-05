<?php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/auth.php';
require_once __DIR__ . '/../inc/csrf.php';
require_admin();

$info = $error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $confirm = trim($_POST['confirm'] ?? '');
    if ($confirm === 'RESET') {
        $pdo->beginTransaction();
        $pdo->exec("DELETE FROM votes");
        $pdo->exec("UPDATE voters SET has_voted = 0");
        $pdo->commit();
        $info = "Semua suara telah direset.";
    } else {
        $error = "Ketik 'RESET' dengan huruf besar untuk konfirmasi.";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Reset Suara • <?= APP_NAME ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>
  <nav class="nav">
    <div class="brand"><img src="<?= BASE_URL ?>/assets/logo.svg" alt="Logo"><span>Admin • Reset</span></div>
    <div class="actions">
      <a class="btn btn-secondary" href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a>
      <a class="btn btn-ghost" href="<?= BASE_URL ?>/logout.php">Logout</a>
    </div>
  </nav>
  <div class="container">
    <?php if($info): ?><div class="alert alert-success"><?= htmlspecialchars($info) ?></div><?php endif; ?>
    <?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <div class="card"><div class="card-body">
      <h3>Reset Semua Suara</h3>
      <p class="lead">Tindakan ini akan <b>menghapus semua data suara</b> dan menandai semua pemilih menjadi "Belum memilih".</p>
      <form method="post" class="form">
        <?php csrf_field() ?>
        <label>Ketik <b>RESET</b> untuk konfirmasi</label>
        <input class="input" name="confirm" placeholder="RESET">
        <button class="btn btn-danger" type="submit">Reset</button>
      </form>
    </div></div>
  </div>
</body>
</html>
