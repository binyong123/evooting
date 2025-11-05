<?php
// Konfigurasi dasar aplikasi
define('APP_NAME', 'eVoting');
define('ORG_NAME', 'SMA ISLAM AL MARUF'); // nama sekolah/instansi yang tampil di UI
define('BASE_URL', '/evooting'); // sesuaikan jika folder berbeda

// Konfigurasi database (XAMPP default: user root tanpa password)
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'evooting');
define('DB_USER', 'root');
define('DB_PASS', '');

// Upload
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', BASE_URL . '/uploads/');
?>
