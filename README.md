# Mini Project PHP

Aplikasi login & registrasi pengguna dengan PHP + MySQL (mysqli), dilengkapi dashboard daftar pengguna dan pencarian nama.

## Struktur File

| File | Fungsi |
| --- | --- |
| `koneksi.example.php` | Template koneksi database (salin ke `koneksi.php`) |
| `test_koneksi.php` | Cek koneksi database |
| `registrasi.php` / `proses_registrasi.php` | Form & proses pendaftaran akun |
| `login.php` / `login_proses.php` | Form & proses login |
| `dashboard.php` | Halaman daftar pengguna + pencarian (butuh login) |
| `logout.php` | Menghapus session dan kembali ke login |
| `style.css` | Styling seluruh halaman |

> `koneksi.php` sengaja tidak ikut di-commit agar password database tidak terekspos di GitHub.

## Cara Menjalankan

1. Buat database `mini_project_php` dan tabel `users`:

```sql
CREATE DATABASE mini_project_php;
USE mini_project_php;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

2. Salin `koneksi.example.php` menjadi `koneksi.php`, lalu isi `$user`, `$pass`, dan `$db` sesuai database lokalmu.
3. Jalankan lewat server lokal (mis. XAMPP / PHP built-in server):

```bash
php -S localhost:8000
```

4. Buka `http://localhost:8000/registrasi.php`, daftar akun, lalu login.
5. (Opsional) Buka `test_koneksi.php` untuk memastikan koneksi database berhasil.
