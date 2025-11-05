<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function find_user_by_email($email)
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    return $stmt->fetch();
}

function current_user()
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in()
{
    return isset($_SESSION['user']);
}

function has_role($role)
{
    return is_logged_in() && ($_SESSION['user']['role'] ?? '') === $role;
}

function require_login()
{
    if (!is_logged_in()) {
        header('Location: ' . url('login.php'));
        exit;
    }
}

function require_role($role)
{
    require_login();
    if (!has_role($role)) {
        http_response_code(403);
        echo "<h1 style='font-family: system-ui, sans-serif'>403 - Akses ditolak</h1>";
        exit;
    }
}

function login_user($email, $password)
{
    $user = find_user_by_email($email);
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user'] = $user;
        return true;
    }
    return false;
}

function logout_user()
{
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

function user_has_voted($user_id)
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM votes WHERE user_id = ?');
    $stmt->execute([$user_id]);
    return $stmt->fetchColumn() > 0;
}
