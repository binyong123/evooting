<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');

$page_title = 'Dashboard';
include __DIR__ . '/../includes/header.php';

$totalCandidates = (int)$pdo->query("SELECT COUNT(*) FROM candidates")->fetchColumn();
$totalVoters = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='voter'")->fetchColumn();
$totalVotes = (int)$pdo->query("SELECT COUNT(*) FROM votes")->fetchColumn();
$alreadyVoted = (int)$pdo->query("SELECT COUNT(DISTINCT user_id) FROM votes")->fetchColumn();
$notVoted = max($totalVoters - $alreadyVoted, 0);

// data untuk chart
$rows = $pdo->query("SELECT c.name, COUNT(v.id) as total FROM candidates c LEFT JOIN votes v ON v.candidate_id = c.id GROUP BY c.id ORDER BY c.id")->fetchAll();
?>
<div class="grid">
  <div class="card">
    <h3>Ringkasan</h3>
    <div class="grid">
      <div class="stat"><div class="label">Kandidat</div><div class="value"><?= $totalCandidates ?></div></div>
      <div class="stat"><div class="label">Pemilih</div><div class="value"><?= $totalVoters ?></div></div>
      <div class="stat"><div class="label">Suara Masuk</div><div class="value"><?= $totalVotes ?></div></div>
      <div class="stat"><div class="label">Sudah Memilih</div><div class="value"><?= $alreadyVoted ?></div></div>
      <div class="stat"><div class="label">Belum Memilih</div><div class="value"><?= $notVoted ?></div></div>
    </div>
  </div>
  <div class="card">
    <h3>Grafik Perolehan Suara</h3>
    <canvas id="chartVotes" height="140"></canvas>
    <script>
      const labels = <?= json_encode(array_column($rows, 'name')) ?>;
      const dataVals = <?= json_encode(array_map('intval', array_column($rows, 'total'))) ?>;
      document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('chartVotes');
        if (window.Chart && ctx) {
          new Chart(ctx, {
            type: 'bar',
            data: {
              labels,
              datasets: [{ label:'Suara', data: dataVals }]
            },
            options: {
              plugins: { legend: { display: false } },
              scales: { y: { beginAtZero: true, precision: 0 } }
            }
          });
        }
      });
    </script>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
