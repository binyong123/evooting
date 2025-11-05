<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');

$page_title = 'Hasil';
include __DIR__ . '/../includes/header.php';

$rows = $pdo->query("SELECT c.id, c.name, c.photo, COUNT(v.id) as total FROM candidates c LEFT JOIN votes v ON v.candidate_id = c.id GROUP BY c.id ORDER BY total DESC, c.id ASC")->fetchAll();
$totalVotes = (int)$pdo->query("SELECT COUNT(*) FROM votes")->fetchColumn();
?>
<div class="card">
  <h3>Hasil Perolehan Suara</h3>
  <?php if (!$rows): ?>
    <div class="empty">Belum ada kandidat.</div>
  <?php else: ?>
  <div class="grid">
    <?php foreach ($rows as $r): ?>
    <div class="card">
      <div class="kandidat-card">
        <img src="<?= $r['photo'] ? base_url('/uploads/candidates/'.$r['photo']) : base_url('/assets/img/logo.svg') ?>" alt="foto">
        <div>
          <div class="name"><?= e($r['name']) ?></div>
          <div class="meta">Total Suara: <b><?= (int)$r['total'] ?></b></div>
          <?php
            $pct = $totalVotes ? round(((int)$r['total'] / $totalVotes) * 100, 2) : 0;
          ?>
          <div class="meta">Persentase: <?= $pct ?>%</div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <hr style="border-color: rgba(255,255,255,.08); margin:1rem 0;">
  <canvas id="chartResults" height="140"></canvas>
  <script>
    const labels = <?= json_encode(array_column($rows, 'name')) ?>;
    const dataVals = <?= json_encode(array_map('intval', array_column($rows, 'total'))) ?>;
    document.addEventListener('DOMContentLoaded', () => {
      const ctx = document.getElementById('chartResults');
      if (window.Chart && ctx) {
        new Chart(ctx, {
          type: 'pie',
          data: { labels, datasets: [{ data: dataVals }] },
          options: { plugins: { legend: { position:'bottom' } } }
        });
      }
    });
  </script>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
