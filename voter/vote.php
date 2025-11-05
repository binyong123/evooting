<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('voter');

$page_title = 'Pemungutan Suara';
include __DIR__ . '/../includes/header.php';

// Apakah sudah vote?
$userId = current_user()['id'];
$existing = $pdo->prepare("SELECT id FROM votes WHERE user_id = ? LIMIT 1");
$existing->execute([$userId]);
$hasVoted = (bool)$existing->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$hasVoted) {
    verify_csrf();
    $candidateId = (int)($_POST['candidate_id'] ?? 0);
    // Pastikan kandidat ada & aktif
    $stmt = $pdo->prepare("SELECT id FROM candidates WHERE id=? AND active=1");
    $stmt->execute([$candidateId]);
    if ($stmt->fetch()) {
        try {
            $insert = $pdo->prepare("INSERT INTO votes (user_id, candidate_id) VALUES (?, ?)");
            $insert->execute([$userId, $candidateId]);
            flash('success', 'Terima kasih! Suara Anda berhasil direkam.');
            redirect('/voter/vote.php');
        } catch (Throwable $e) {
            flash('error', 'Gagal menyimpan suara: ' . $e->getMessage());
            redirect('/voter/vote.php');
        }
    } else {
        flash('error', 'Kandidat tidak ditemukan atau tidak aktif.');
        redirect('/voter/vote.php');
    }
}

$rows = $pdo->query("SELECT * FROM candidates WHERE active=1 ORDER BY id ASC")->fetchAll();
?>
<div class="card">
  <h3>Pemungutan Suara</h3>
  <?php if ($hasVoted): ?>
    <div class="empty">
      Anda sudah memberikan suara. Terima kasih telah berpartisipasi! 🎉
      <div style="margin-top:.8rem"><a class="btn-secondary" href="<?= base_url('/index.php') ?>">Kembali</a></div>
    </div>
  <?php else: ?>
    <?php if (!$rows): ?>
      <div class="empty">Belum ada kandidat aktif.</div>
    <?php else: ?>
      <div class="grid">
        <?php foreach ($rows as $r): ?>
          <div class="card">
            <div class="kandidat-card">
              <img src="<?= $r['photo'] ? base_url('/uploads/candidates/'.$r['photo']) : base_url('/assets/img/logo.svg') ?>" alt="foto">
              <div>
                <div class="name"><?= e($r['name']) ?></div>
                <?php if (!empty($r['vision'])): ?><div class="meta"><b>Visi:</b> <?= e($r['vision']) ?></div><?php endif; ?>
                <?php if (!empty($r['mission'])): ?><div class="meta"><b>Misi:</b> <?= e($r['mission']) ?></div><?php endif; ?>
              </div>
            </div>
            <form action="<?= base_url('/voter/vote.php') ?>" method="post" style="margin-top:.8rem">
              <?php csrf_field(); ?>
              <input type="hidden" name="candidate_id" value="<?= (int)$r['id'] ?>">
              <button class="btn" type="submit">Pilih <?= e($r['name']) ?></button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
