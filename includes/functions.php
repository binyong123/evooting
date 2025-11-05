<?php
// evooting/includes/functions.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

function base_url($path = '') {
    $base = rtrim(constant('BASE_URL'), '/');
    $p = '/' . ltrim($path, '/');
    return $base . $p;
}

function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field() {
    $t = htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8');
    echo '<input type="hidden" name="csrf" value="'.$t.'">';
}

function verify_csrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf'] ?? '';
        if (!$token || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
            http_response_code(400);
            exit('CSRF token tidak valid.');
        }
    }
}

function flash($key, $value = null) {
    if ($value === null) { // get
        $msg = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $msg;
    } else { // set
        $_SESSION['flash'][$key] = $value;
    }
}

function e($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }

function redirect($path) {
    header("Location: " . base_url($path));
    exit;
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function is_logged_in() { return !!current_user(); }

function require_login() {
    if (!is_logged_in()) {
        flash('error', 'Silakan login terlebih dahulu.');
        redirect('/index.php');
    }
}

function require_role($role) {
    require_login();
    if ((current_user()['role'] ?? null) !== $role) {
        http_response_code(403);
        exit('Akses ditolak.');
    }
}

function ensure_upload_dir($dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}

function upload_candidate_photo($file) {
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) { return null; }
    if ($file['error'] !== UPLOAD_ERR_OK) { throw new RuntimeException('Upload gagal.'); }
    $allowed = ['jpg','jpeg','png','webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) { throw new RuntimeException('Format foto harus jpg/jpeg/png/webp.'); }
    if ($file['size'] > 2*1024*1024) { throw new RuntimeException('Ukuran foto maks 2MB.'); }
    $fname = bin2hex(random_bytes(8)) . '.' . $ext;
    $destDir = __DIR__ . '/../uploads/candidates';
    ensure_upload_dir($destDir);
    $dest = $destDir . '/' . $fname;
    if (!move_uploaded_file($file['tmp_name'], $dest)) { throw new RuntimeException('Gagal memindahkan file.'); }
    return $fname;
}

