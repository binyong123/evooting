<?php
require_once __DIR__ . '/../includes/bootstrap.php';

// Jalankan sekali untuk membuat admin pertama
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? 'Administrator');
    $email = trim($_POST['email'] ?? 'admin@evooting.local');
    $password = $_POST['password'] ?? '';
    if (!$password) {
        flash('error', 'Password wajib diisi.');
        redirect('/util/seed_admin.php');
    }
    // Cek apakah admin sudah ada
    $ex = $pdo->query("SELECT id FROM users WHERE role='admin' LIMIT 1")->fetch();
    if ($ex) {
        flash('error', 'Admin sudah ada.');
        redirect('/index.php');
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'admin')");
    $stmt->execute([$name, $email, $hash]);
    flash('success', 'Admin berhasil dibuat. Silakan login.');
    redirect('/index.php#login');
}

$page_title = 'Buat Admin';
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <h3>Inisialisasi Admin Pertama</h3>
  <p>Gunakan halaman ini <b>sekali</b> untuk membuat akun admin pertama. Setelah itu, Anda dapat menghapus file <code>util/seed_admin.php</code> demi keamanan.</p>
  <form class="form" action="<?= base_url('/util/seed_admin.php') ?>" method="post">
    <?php csrf_field(); ?>
    <label>Nama
      <input class="input" type="text" name="name" value="Administrator" required>
    </label>
    <label>Email
      <input class="input" type="email" name="email" value="admin@evooting.local" required>
    </label>
    <label>Password
      <input class="input" type="password" name="password" placeholder="Admin123!" required>
    </label>
    <button class="btn" type="submit">Buat Admin</button>
  </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
