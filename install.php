<?php
require_once __DIR__ . '/inc/config.php';

// Koneksi tanpa memilih DB (untuk membuat DB jika belum ada)
try {
  $pdo0 = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
  ]);
} catch(PDOException $e){
  die('Gagal konek MySQL: ' . htmlspecialchars($e->getMessage()));
}

// Buat database jika belum ada
$pdo0->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

// Koneksi ke DB
require_once __DIR__ . '/inc/db.php';

// Buat tabel (tanpa admin, tanpa token)
$pdo->exec("
CREATE TABLE IF NOT EXISTS voters (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  has_voted TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS candidates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  description TEXT NULL,
  photo VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS votes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  voter_id INT NOT NULL UNIQUE,
  candidate_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_votes_voter FOREIGN KEY (voter_id) REFERENCES voters(id) ON DELETE CASCADE,
  CONSTRAINT fk_votes_candidate FOREIGN KEY (candidate_id) REFERENCES candidates(id) ON DELETE CASCADE
) ENGINE=InnoDB;
");

// Tangani penambahan kandidat awal
$message = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $raw = trim($_POST['candidate_names'] ?? '');
  $lines = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw)));
  if ($lines) {
    $stmt = $pdo->prepare("INSERT INTO candidates (name, description) VALUES (?, ?)");
    foreach ($lines as $ln) {
      $stmt->execute([$ln, null]);
    }
    $message = "Kandidat awal berhasil ditambahkan: " . count($lines) . " kandidat.";
  } else {
    $message = "Tidak ada nama kandidat yang dimasukkan. Anda bisa menambahkan nanti via SQL.";
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Instalasi • <?= APP_NAME ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>
  <div class="container" style="max-width:780px">
    <div class="card" style="margin-top:40px"><div class="card-body">
      <h2>Instalasi Selesai</h2>
      <p class="lead">Database & tabel siap. (Tanpa admin & tanpa token.)</p>
      <?php if($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
      <form method="post" class="form">
        <h3>Tambah Kandidat Awal (opsional)</h3>
        <p class="lead">Masukkan satu nama kandidat per baris. Anda bisa lewati langkah ini.</p>
        <textarea class="input" name="candidate_names" rows="6" placeholder="Contoh:
Kandidat A
Kandidat B
Kandidat C"></textarea>
        <button class="btn btn-primary" type="submit">Simpan Kandidat</button>
      </form>
      <div class="actions" style="margin-top:14px">
        <a class="btn btn-secondary" href="<?= BASE_URL ?>/results.php">Lihat Hasil</a>
        <a class="btn btn-primary" href="<?= BASE_URL ?>/register.php">Daftar Pemilih</a>
        <a class="btn btn-ghost" href="<?= BASE_URL ?>">Beranda</a>
      </div>
      <p class="lead">Demi keamanan, <b>hapus file <code>install.php</code></b> setelah selesai.</p>
    </div></div>
  </div>
</body>
</html>
