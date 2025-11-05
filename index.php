<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Ambil ringkasan (aman: jika tabel belum ada -> redirect ke install)
try {
  $total_voters     = (int)$pdo->query("SELECT COUNT(*) AS c FROM voters")->fetch()['c'];
  $total_votes      = (int)$pdo->query("SELECT COUNT(*) AS c FROM votes")->fetch()['c'];
  $total_candidates = (int)$pdo->query("SELECT COUNT(*) AS c FROM candidates")->fetch()['c'];
} catch (PDOException $e) {
  // Tabel belum ada → arahkan ke installer
  header('Location: ' . BASE_URL . '/install.php');
  exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= APP_NAME ?> • <?= ORG_NAME ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
  <script defer src="<?= BASE_URL ?>/assets/script.js"></script>
</head>
<body>
  <nav class="nav">
    <div class="brand">
      <img src="<?= BASE_URL ?>/assets/logo.png" alt="Logo SMA">
      <div><span><?= ORG_NAME ?></span><small>eVoting</small></div>
    </div>
    <div class="actions">
      <a class="btn btn-secondary" href="<?= BASE_URL ?>/results.php">Lihat Hasil</a>
      <?php if(empty($_SESSION['voter_id'])): ?>
        <a class="btn btn-primary" href="<?= BASE_URL ?>/register.php">Daftar</a>
        <a class="btn btn-ghost" href="<?= BASE_URL ?>/voter_login.php">Masuk</a>
      <?php else: ?>
        <span class="badge">Halo, <?= htmlspecialchars($_SESSION['voter_name']) ?></span>
        <a class="btn btn-primary" href="<?= BASE_URL ?>/vote.php">Mulai Memilih</a>
        <a class="btn btn-ghost" href="<?= BASE_URL ?>/logout.php">Keluar</a>
      <?php endif; ?>
    </div>
  </nav>

  <div class="container">
    <section class="hero">
      <div class="card">
        <div class="card-body">
          <h1>eVoting <?= ORG_NAME ?>,<br>tanpa token & daftar mandiri</h1>
          <p class="lead">
            Pemilih cukup <b>daftar akun</b> (email & password) lalu <b>pilih kandidat</b>.
            Satu akun satu suara. Sederhana, aman, dan modern.
          </p>
          <div class="actions">
            <?php if(empty($_SESSION['voter_id'])): ?>
              <a class="btn btn-primary" href="<?= BASE_URL ?>/register.php">Daftar Sekarang</a>
              <a class="btn btn-secondary" href="<?= BASE_URL ?>/voter_login.php">Masuk</a>
            <?php else: ?>
              <a class="btn btn-primary" href="<?= BASE_URL ?>/vote.php">Lanjut Memilih</a>
              <a class="btn btn-secondary" href="<?= BASE_URL ?>/results.php">Lihat Hasil</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <div class="card card-center"><div class="illus" aria-hidden="true" style="width:100%"></div></div>
    </section>

    <div class="kpis" style="margin-top:22px">
      <div class="kpi"><div class="label">Total Akun</div><div class="value"><?= $total_voters ?></div></div>
      <div class="kpi"><div class="label">Sudah Memilih</div><div class="value"><?= $total_votes ?></div></div>
      <div class="kpi"><div class="label">Kandidat</div><div class="value"><?= $total_candidates ?></div></div>
      <div class="kpi"><div class="label">Partisipasi</div><div class="value"><?= $total_voters ? round($total_votes/$total_voters*100) : 0 ?>%</div></div>
    </div>

    <section style="margin-top:18px">
      <div class="grid grid-3">
        <div class="card"><div class="card-body"><h3>Daftar Mandiri</h3>
          <p class="lead">Pengguna membuat akun sendiri (email + password). Tidak perlu token atau admin.</p>
        </div></div>
        <div class="card"><div class="card-body"><h3>Aman</h3>
          <p class="lead">Password di‑hash, proteksi CSRF, dan 1 akun 1 suara.</p>
        </div></div>
        <div class="card"><div class="card-body"><h3>Transparan</h3>
          <p class="lead">Hasil real‑time dengan persentase & total suara.</p>
        </div></div>
      </div>
    </section>

    <p class="footer">© <?= date('Y') ?> — <?= ORG_NAME ?> • Folder: <code>htdocs/evooting</code></p>
  </div>
</body>
</html>
