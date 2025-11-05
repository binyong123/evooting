<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';

function redirect($path) {
    header("Location: " . $path);
    exit;
}

function is_user() { return !empty($_SESSION['voter_id']); }
function require_user() { if (!is_user()) redirect(BASE_URL . '/voter_login.php'); }

function register_user($name, $email, $password) {
    global $pdo;
    // Validasi dasar
    if (!$name || !$email || !$password) return "Semua kolom wajib diisi.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return "Email tidak valid.";
    if (strlen($password) < 6) return "Password minimal 6 karakter.";
    // Cek unik email
    $cek = $pdo->prepare("SELECT id FROM voters WHERE email = ? LIMIT 1");
    $cek->execute([$email]);
    if ($cek->fetch()) return "Email sudah terdaftar.";
    // Simpan
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $ins = $pdo->prepare("INSERT INTO voters (name, email, password_hash, created_at) VALUES (?,?,?,NOW())");
    $ins->execute([$name, $email, $hash]);
    $_SESSION['voter_id'] = $pdo->lastInsertId();
    $_SESSION['voter_name'] = $name;
    $_SESSION['voter_email'] = $email;
    return true;
}

function login_user($email, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id, name, email, password_hash FROM voters WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if ($u && password_verify($password, $u['password_hash'])) {
        $_SESSION['voter_id'] = $u['id'];
        $_SESSION['voter_name'] = $u['name'];
        $_SESSION['voter_email'] = $u['email'];
        return true;
    }
    return false;
}

function logout() {
    session_unset();
    session_destroy();
}
?>
