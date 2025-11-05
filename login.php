<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf($token)) {
        $err = 'Token tidak valid. Silakan coba lagi.';
    } elseif (!$email || !$password) {
        $err = 'Email dan kata sandi wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = 'Format email tidak valid.';
    } else {
        if (login_user($email, $password)) {
            header('Location: ' . url('dashboard.php'));
            exit;
        } else {
            $err = 'Email atau kata sandi salah.';
        }
    }
}
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card card-surface p-4">
        <h4 class="mb-3">Masuk</h4>
        <?php if ($err): ?>
          <div class="alert alert-danger"><?= esc($err) ?></div>
        <?php endif; ?>
        <form method="post" novalidate>
          <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()) ?>">
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Kata Sandi</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="d-flex align-items-center justify-content-between">
            <button class="btn btn-primary" type="submit">Masuk</button>
            <a href="<?= url('register.php') ?>" class="small">Belum punya akun? Daftar</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
