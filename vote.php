<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/auth.php';
require_once __DIR__ . '/inc/csrf.php';
require_once __DIR__ . '/inc/db.php';
require_user();

// Ambil data user
global $pdo;
$stmt = $pdo->prepare("SELECT id, name, has_voted FROM voters WHERE id = ?");
$stmt->execute([$_SESSION['voter_id']]);
$voter = $stmt->fetch();

if (!$voter) { header('Location: ' . BASE_URL . '/voter_login.php'); exit; }

// Proses vote
$success = $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $candidate_id = intval($_POST['candidate_id'] ?? 0);
    if ($voter['has_voted']) {
        $error = "Anda sudah memilih sebelumnya.";
    } else {
        try {
            $pdo->beginTransaction();
            // pastikan kandidat ada
            $ck = $pdo->prepare("SELECT id FROM candidates WHERE id = ?");
            $ck->execute([$candidate_id]);
            if (!$ck->fetch()) throw new Exception("Kandidat tidak valid.");
            // insert vote (unik per voter)
            $ins = $pdo->prepare("INSERT INTO votes (voter_id, candidate_id, created_at) VALUES (?,?,NOW())");
            $ins->execute([$voter['id'], $candidate_id]);
            // update status voter
            $up = $pdo->prepare("UPDATE voters SET has_voted = 1 WHERE id = ?");
            $up->execute([$voter['id']]);
            $pdo->commit();
            $success = "Terima kasih, suara Anda berhasil direkam.";
            // refresh voter status
            $stmt->execute([$_SESSION['voter_id']]);
            $voter = $stmt->fetch();
        } catch(Exception $e) {
            $pdo->rollBack();
            $error = "Gagal menyimpan suara: " . htmlspecialchars($e->getMessage());
        }
    }
}

// Ambil kandidat
$cands = $pdo->query("SELECT id, name, description, photo FROM candidates ORDER BY id ASC")->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Pilih Kandidat • <?= APP_NAME ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
  <script defer src="<?= BASE_URL ?>/assets/script.js"></script>
</head>
<body>
  <nav class="nav">
    <div class="brand"><img src="<?= BASE_URL ?>/assets/logo.svg" alt="Logo"><span><?= APP_NAME ?></span></div>
    <div class="actions">
      <span class="badge">Halo, <?= htmlspecialchars($voter['name']) ?></span>
      <a class="btn btn-secondary" href="<?= BASE_URL ?>/results.php">Hasil</a>
      <a class="btn btn-ghost" href="<?= BASE_URL ?>/logout.php">Keluar</a>
    </div>
  </nav>

  <div class="container">
    <div class="card" style="margin:10px 0 20px"><div class="card-body">
      <h2 style="margin:0 0 6px">Pilih Kandidat</h2>
      <p class="lead">Anda hanya dapat memilih <b>1 kali</b>. Pastikan pilihan sudah benar.</p>
      <?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
      <?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    </div></div>

    <?php if(!$cands): ?>
      <div class="alert">Belum ada kandidat. Tambahkan kandidat saat instalasi.</div>
    <?php else: ?>
      <div class="card-list">
        <?php foreach ($cands as $c): ?>
          <div class="candidate">
            <img src="<?= $c['photo'] ? UPLOAD_URL . htmlspecialchars($c['photo']) : (BASE_URL . '/assets/logo.svg') ?>" alt="Foto">
            <div style="flex:1">
              <div style="font-weight:700"><?= htmlspecialchars($c['name']) ?></div>
              <div style="color:#9fb0c7; font-size:14px;"><?= nl2br(htmlspecialchars($c['description'])) ?></div>
            </div>
            <div>
              <form method="post" onsubmit="return confirm('Yakin memilih <?= htmlspecialchars($c['name']) ?>?');">
                <?php csrf_field() ?>
                <input type="hidden" name="candidate_id" value="<?= (int)$c['id'] ?>">
                <button class="btn btn-primary" type="submit" <?= $voter['has_voted'] ? 'disabled' : '' ?>>Pilih</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
