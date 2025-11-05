# evooting (PHP + MySQL - XAMPP)

Aplikasi e-voting sederhana, profesional, dan modern. Fitur:
- Autentikasi admin & pemilih (password hashed).
- CRUD kandidat (+ unggah foto).
- Manajemen pemilih.
- Pemungutan suara (1 pemilih = 1 suara, dicegah lewat UNIQUE KEY).
- Dashboard & grafik hasil (Chart.js).

## Cara Pasang (XAMPP)
1. Ekstrak folder `evooting` ini ke `C:\xampp\htdocs\` (Windows) atau `/Applications/XAMPP/htdocs/` (macOS).
2. Jalankan **Apache** & **MySQL** di XAMPP Control Panel.
3. Buat database:
   - Buka `http://localhost/phpmyadmin`
   - Buat DB `evooting` dan **Import** file `db.sql`.
4. Sesuaikan `config.php` jika perlu (user/password MySQL atau BASE_URL).
5. Buka `http://localhost/evooting/util/seed_admin.php` lalu buat **admin pertama**.
6. Login di `http://localhost/evooting/` menggunakan email/password admin yang baru dibuat.
7. (Opsional) Hapus file `util/seed_admin.php` setelah admin dibuat.

## Struktur
```
evooting/
  admin/ (dashboard, kandidat, pemilih, hasil)
  assets/ (css, js, img)
  auth/ (login, logout)
  includes/ (header, footer, helper)
  voter/ (vote)
  uploads/candidates/ (foto kandidat)
  db.sql
  config.php
  index.php
```
## Keamanan
- SQL: semuanya pakai **prepared statement** (PDO).
- **password_hash/password_verify** untuk sandi.
- **CSRF token** untuk form POST.
- Upload file dibatasi tipe & ukuran (≤2MB).

Selamat mencoba! 🎉
