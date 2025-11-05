<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');

$action = $_GET['action'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (($_POST['form'] ?? '') === 'add_voter') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if (!$name || !$email || !$password) {
            flash('error', 'Semua kolom wajib diisi.');
            redirect('/admin/voters.php');
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'voter')");
            $stmt->execute([$name, $email, $hash]);
            flash('success', 'Pemilih ditambahkan.');
        } catch (Throwable $e) {
            flash('error', 'Gagal menambah pemilih: ' . $e->getMessage());
        }
        redirect('/admin/voters.php');
    }
}

if ($action === 'delete' && $id) {
    verify_csrf();
    $pdo->prepare("DELETE FROM users WHERE id=? AND role='voter'")->execute([$id]);
    flash('success', 'Pemilih dihapus.');
    redirect('/admin/voters.php');
}

$page_title = 'Pemilih';
include __DIR__ . '/../includes/header.php';

$rows = $pdo->query("SELECT id, name, email, created_at FROM users WHERE role='voter' ORDER BY id DESC")->fetchAll();
?>
<div class="grid">
  <div class="card">
    <h3>Tambah Pemilih</h3>
    <form class="form" action="<?= base_url('/admin/voters.php') ?>" method="post">
      <?php csrf_field(); ?>
      <input type="hidden" name="form" value="add_voter">
      <div class="row">
        <label style="flex:1">Nama
          <input class="input" type="text" name="name" required>
        </label>
        <label style="flex:1">Email
          <input class="input" type="email" name="email" required>
        </label>
      </div>
      <label>Kata sandi (beri ke pemilih)
        <input class="input" type="text" name="password" value="" placeholder="contoh: P4ssw0rd!" required>
      </label>
      <button class="btn" type="submit">Tambah</button>
    </form>
  </div>
  <div class="card">
    <h3>Daftar Pemilih</h3>
    <?php if (!$rows): ?>
      <div class="empty">Belum ada pemilih.</div>
    <?php else: ?>
    <table class="table">
      <thead><tr><th>#</th><th>Nama</th><th>Email</th><th>Terdaftar</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= (int)$r['id'] ?></td>
          <td><?= e($r['name']) ?></td>
          <td><?= e($r['email']) ?></td>
          <td><?= e($r['created_at']) ?></td>
          <td class="actions">
            <a class="btn-out danger" data-confirm="Hapus pemilih ini?" href="<?= base_url('/admin/voters.php?action=delete&id='.$r['id'].'&csrf='.csrf_token()) ?>">Hapus</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
