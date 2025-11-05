<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/csrf.php';

$err = ''; $msg = '';
$usersTableExists = false;
try {
    $pdo->query('SELECT 1 FROM users LIMIT 1');
    $usersTableExists = true;
} catch (Exception $e) {
    $usersTableExists = false;
}

if (!$usersTableExists):
?>
<div class="container py-5">
  <div class="alert alert-warning">
    <strong>Langkah diperlukan:</strong> Buat database dan tabel terlebih dahulu melalui phpMyAdmin.<br>
    <ol class="mb-0 mt-2">
      <li>Buat database <code>evooting</code>.</li>
      <li>Import berkas <code>sql/schema.sql</code>.</li>
    </ol>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; exit; endif; ?>

<?php
$adminExists = false;
try {
    $adminExists = (int)$pdo->query('SELECT COUNT(*) FROM users WHERE role = "admin"')->fetchColumn() > 0;
} catch (Exception $e) {}

if ($adminExists):
?>
<div class="container py-5">
  <div class="alert alert-info">Admin sudah tersedia. Silakan <a href="<?= url('login.php') ?>">masuk</a>.</div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; exit; endif; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $token = $_POST['csrf_token'] ?? '';

    if (!verify_csrf($token)) {
        $err = 'Token tidak valid.';
    } elseif (!$name || !$email || !$password) {
        $err = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $err = 'Kata sandi minimal 6 karakter.';
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, "admin")');
            $stmt->execute([$name, $email, $hash]);
            $msg = 'Admin pertama berhasil dibuat. Silakan masuk.';
        } catch (Exception $e) {
            $err = 'Gagal membuat admin: ' . $e->getMessage();
        }
    }
}
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
      <div class="card card-surface p-4">
        <h4 class="mb-3">Setup Admin Pertama</h4>
        <?php if ($err): ?><div class="alert alert-danger"><?= esc($err) ?></div><?php endif; ?>
        <?php if ($msg): ?><div class="alert alert-success"><?= esc($msg) ?></div><?php endif; ?>
        <form method="post" novalidate>
          <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()) ?>">
          <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email Admin</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Kata Sandi</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button class="btn btn-primary" type="submit">Buat Admin</button>
          <a class="btn btn-link" href="<?= url('login.php') ?>">Kembali ke Login</a>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
