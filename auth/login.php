<?php
require_once __DIR__ . '/../includes/bootstrap.php';
verify_csrf();

$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($pass, $user['password_hash'])) {
    $_SESSION['user'] = [
        'id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];
    flash('success', 'Selamat datang, ' . $user['name'] . '!');
    if ($user['role'] === 'admin') {
        redirect('/admin/dashboard.php');
    } else {
        redirect('/voter/vote.php');
    }
} else {
    flash('error', 'Email atau kata sandi salah.');
    redirect('/index.php#login');
}
