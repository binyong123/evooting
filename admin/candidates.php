<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');

$action = $_GET['action'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (($_POST['form'] ?? '') === 'save_candidate') {
        $name = trim($_POST['name'] ?? '');
        $vision = trim($_POST['vision'] ?? '');
        $mission = trim($_POST['mission'] ?? '');
        $active = isset($_POST['active']) ? 1 : 0;
        try {
            $photo = upload_candidate_photo($_FILES['photo'] ?? null);
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
            redirect('/admin/candidates.php' . ($id ? '?action=edit&id='.$id : ''));
        }

        if ($id) {
            // update
            if ($photo) {
                $stmt = $pdo->prepare("UPDATE candidates SET name=?, vision=?, mission=?, photo=?, active=? WHERE id=?");
                $stmt->execute([$name, $vision, $mission, $photo, $active, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE candidates SET name=?, vision=?, mission=?, active=? WHERE id=?");
                $stmt->execute([$name, $vision, $mission, $active, $id]);
            }
            flash('success', 'Kandidat diperbarui.');
        } else {
            $stmt = $pdo->prepare("INSERT INTO candidates (name, vision, mission, photo, active) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $vision, $mission, $photo, $active]);
            flash('success', 'Kandidat ditambahkan.');
        }
        redirect('/admin/candidates.php');
    }
}

if ($action === 'delete' && $id) {
    verify_csrf();
    $pdo->prepare("DELETE FROM candidates WHERE id=?")->execute([$id]);
    flash('success', 'Kandidat dihapus.');
    redirect('/admin/candidates.php');
}

$page_title = 'Kandidat';
include __DIR__ . '/../includes/header.php';

$editing = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM candidates WHERE id=?");
    $stmt->execute([$id]);
    $editing = $stmt->fetch();
}
$rows = $pdo->query("SELECT * FROM candidates ORDER BY id DESC")->fetchAll();
?>
<div class="grid">
  <div class="card">
    <h3><?= $editing ? 'Edit Kandidat' : 'Tambah Kandidat' ?></h3>
    <form class="form" action="<?= base_url('/admin/candidates.php' . ($editing ? '?id='.$editing['id'] : '')) ?>" method="post" enctype="multipart/form-data">
      <?php csrf_field(); ?>
      <input type="hidden" name="form" value="save_candidate">
      <label>Nama
        <input class="input" type="text" name="name" value="<?= e($editing['name'] ?? '') ?>" required>
      </label>
      <label>Visi
        <textarea class="textarea" name="vision" placeholder="Visi"><?= e($editing['vision'] ?? '') ?></textarea>
      </label>
      <label>Misi
        <textarea class="textarea" name="mission" placeholder="Misi"><?= e($editing['mission'] ?? '') ?></textarea>
      </label>
      <div class="row">
        <label style="flex:1">Foto
          <input class="input" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp">
        </label>
        <label style="width:160px; display:flex; align-items:center; gap:.5rem; margin-top:1.6rem">
          <input type="checkbox" name="active" <?= isset($editing['active']) ? ($editing['active'] ? 'checked' : '') : 'checked' ?>> Aktif
        </label>
      </div>
      <div class="actions">
        <button class="btn" type="submit"><?= $editing ? 'Simpan Perubahan' : 'Tambah' ?></button>
        <?php if ($editing): ?>
          <a class="btn-secondary" href="<?= base_url('/admin/candidates.php') ?>">Batal</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
  <div class="card">
    <h3>Daftar Kandidat</h3>
    <?php if (!$rows): ?>
      <div class="empty">Belum ada kandidat.</div>
    <?php else: ?>
    <table class="table">
      <thead><tr><th>#</th><th>Kandidat</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= (int)$r['id'] ?></td>
          <td>
            <div class="kandidat-card">
              <img src="<?= $r['photo'] ? base_url('/uploads/candidates/'.$r['photo']) : base_url('/assets/img/logo.svg') ?>" alt="foto">
              <div>
                <div class="name"><?= e($r['name']) ?></div>
                <div class="meta">Visi: <?= e(mb_strimwidth($r['vision'] ?? '', 0, 60, '…','UTF-8')) ?></div>
              </div>
            </div>
          </td>
          <td><?= $r['active'] ? 'Aktif' : 'Nonaktif' ?></td>
          <td><?= e($r['created_at']) ?></td>
          <td class="actions">
            <a class="btn-secondary" href="<?= base_url('/admin/candidates.php?action=edit&id='.$r['id']) ?>">Edit</a>
            <a class="btn-out danger" data-confirm="Hapus kandidat ini?" href="<?= base_url('/admin/candidates.php?action=delete&id='.$r['id'].'&csrf='.csrf_token()) ?>">Hapus</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
