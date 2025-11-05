<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/db.php';

// Stats
$total_voters = (int)$pdo->query("SELECT COUNT(*) AS c FROM voters")->fetch()['c'];
$total_votes  = (int)$pdo->query("SELECT COUNT(*) AS c FROM votes")->fetch()['c'];
$cands = $pdo->query("SELECT c.id, c.name, c.photo, COUNT(v.id) AS total
                      FROM candidates c
                      LEFT JOIN votes v ON v.candidate_id = c.id
                      GROUP BY c.id
                      ORDER BY total DESC, c.name ASC")->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Hasil • <?= APP_NAME ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>
  <nav class="nav">
    <div class="brand"><img src="<?= BASE_URL ?>/assets/logo.svg" alt="Logo"><span><?= APP_NAME ?></span></div>
    <div class="actions">
      <a class="btn btn-secondary" href="<?= BASE_URL ?>">Beranda</a>
    </div>
  </nav>

  <div class="container">
    <div class="kpis">
      <div class="kpi"><div class="label">Total Akun</div><div class="value"><?= $total_voters ?></div></div>
      <div class="kpi"><div class="label">Total Suara Masuk</div><div class="value"><?= $total_votes ?></div></div>
      <div class="kpi"><div class="label">Partisipasi</div><div class="value"><?= $total_voters ? round($total_votes/$total_voters*100) : 0 ?>%</div></div>
      <div class="kpi"><div class="label">Kandidat</div><div class="value"><?= count($cands) ?></div></div>
    </div>

    <div class="card" style="margin-top:18px"><div class="card-body">
      <h2 style="margin:4px 0 10px">Perolehan Suara</h2>
      <?php if(!$cands): ?>
        <div class="alert">Belum ada data.</div>
      <?php else: ?>
        <div class="grid" style="gap:12px">
        <?php foreach ($cands as $c): 
          $pct = $total_votes ? round($c['total'] / $total_votes * 100, 1) : 0;
        ?>
          <div class="card" style="padding:14px">
            <div style="display:flex; align-items:center; gap:12px">
              <img src="<?= $c['photo'] ? UPLOAD_URL . htmlspecialchars($c['photo']) : (BASE_URL . '/assets/logo.svg') ?>" alt="Foto" style="width:46px;height:46px;border-radius:10px;border:1px solid rgba(148,163,184,.22);object-fit:cover">
              <div style="flex:1">
                <div style="font-weight:800"><?= htmlspecialchars($c['name']) ?></div>
                <div class="progress" aria-label="progress <?= htmlspecialchars($c['name']) ?>"><div style="width: <?= $pct ?>%"></div></div>
                <div style="display:flex;justify-content:space-between;color:#9fb0c7;font-size:13px;margin-top:6px">
                  <span><?= $pct ?>%</span><span><?= (int)$c['total'] ?> suara</span>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div></div>
    <p class="footer">Hasil diperbarui otomatis saat halaman dimuat.</p>
  </div>
</body>
</html>
