<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_login();

$user = current_user();

// Hitung metrik ringkas
$counts = ['candidates' => 0, 'voters' => 0, 'votes' => 0];
try {
  $counts['candidates'] = (int)$pdo->query('SELECT COUNT(*) FROM candidates')->fetchColumn();
  $counts['voters']     = (int)$pdo->query('SELECT COUNT(*) FROM users WHERE role = "voter"')->fetchColumn();
  $counts['votes']      = (int)$pdo->query('SELECT COUNT(*) FROM votes')->fetchColumn();
} catch (Exception $e) {}
?>
<div class="container py-5">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <h3 class="m-0">Halo, <?= esc($user['name']) ?>!</h3>
    <span class="badge badge-role rounded-pill px-3 py-2"><?= esc(ucfirst($user['role'])) ?></span>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card card-surface p-4">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <div class="text-muted small">Kandidat</div>
            <div class="fs-4 fw-bold"><?= esc($counts['candidates']) ?></div>
          </div>
          <i class="bi bi-people fs-1 text-primary"></i>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card card-surface p-4">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <div class="text-muted small">Pemilih</div>
            <div class="fs-4 fw-bold"><?= esc($counts['voters']) ?></div>
          </div>
          <i class="bi bi-person-check fs-1 text-success"></i>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card card-surface p-4">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <div class="text-muted small">Suara Masuk</div>
            <div class="fs-4 fw-bold"><?= esc($counts['votes']) ?></div>
          </div>
          <i class="bi bi-clipboard-check fs-1 text-secondary"></i>
        </div>
      </div>
    </div>
  </div>

  <?php if ($user['role'] === 'voter'): ?>
    <div class="card card-surface p-4">
      <h5 class="mb-3">Aksi Pemilih</h5>
      <?php if (!user_has_voted($user['id'])): ?>
          <p class="text-muted">Anda belum memberikan suara.</p>
          <a href="<?= url('vote.php') ?>" class="btn btn-primary btn-lg"><i class="bi bi-check2-circle"></i> Mulai Memilih</a>
      <?php else: ?>
          <div class="alert alert-success d-flex align-items-center" role="alert">
            <i class="bi bi-patch-check-fill me-2"></i>
            <div>Terima kasih! Anda sudah memilih. Lihat <a href="<?= url('results.php') ?>">hasil sementara</a>.</div>
          </div>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <div class="card card-surface p-4">
      <h5 class="mb-3">Aksi Admin</h5>
      <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-primary" href="<?= url('admin/candidates.php') ?>"><i class="bi bi-people"></i> Kelola Kandidat</a>
        <a class="btn btn-outline-primary" href="<?= url('admin/voters.php') ?>"><i class="bi bi-person-lines-fill"></i> Kelola Pemilih</a>
        <a class="btn btn-outline-secondary" href="<?= url('results.php') ?>"><i class="bi bi-bar-chart"></i> Lihat Hasil</a>
      </div>
    </div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
