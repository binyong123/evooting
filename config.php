<?php
// evooting/config.php
// Ubah sesuai environment XAMPP Anda
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'evooting');
define('DB_USER', 'root');
define('DB_PASS', '');
// Sesuaikan jika folder ditempatkan bukan di http://localhost/evooting
define('BASE_URL', 'http://localhost/evooting');

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo "Gagal koneksi database. Pastikan MySQL berjalan & config.php benar. Pesan: " . htmlspecialchars($e->getMessage());
    exit;
}
