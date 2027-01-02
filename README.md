# Mini Project PHP

Aplikasi login & registrasi pengguna dengan PHP + MySQL (mysqli), dilengkapi dashboard daftar pengguna, pencarian nama, flash message, log aktivitas, class `User`, dan pengujian strict typing (Mini Project Modul 3).

## Struktur File

| File | Fungsi |
| --- | --- |
| `koneksi.example.php` | Template koneksi database (salin ke `koneksi.php`) |
| `test_koneksi.php` | Cek koneksi database |
| `lib/fungsi.php` | `set_flash()`, `tampilkan_flash()`, `catat_log()`, `wajib_login()` (strict typing) |
| `model/user.php` | Class `User` dengan property private dan method `set_user()`, `get_nama()`, `get_user()` |
| `registrasi.php` / `proses_registrasi.php` | Form & proses pendaftaran akun (validasi array `$errors`, tampil semua error sekaligus) |
| `login.php` / `login_proses.php` | Form & proses login |
| `dashboard.php` | Halaman sapaan lewat `User::get_nama()`, daftar pengguna + pencarian (butuh login) |
| `log.php` | Tabel riwayat & rekap aktivitas dari `log_aktivitas.txt` (butuh login) |
| `log_aktivitas.txt` | File teks catatan aktivitas (format: `[waktu] \| aksi \| keterangan`) |
| `uji_tipe.php` | Demo penangkapan `TypeError` akibat `declare(strict_types=1)` |
| `logout.php` | Pencatatan log, penghapusan session, dan kembali ke login |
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
6. Setelah login, buka `log.php` untuk melihat riwayat dan rekap aktivitas, atau `uji_tipe.php` untuk menguji strict typing.

## Catatan Modul 3

- Form registrasi memakai `novalidate` agar seluruh validasi sisi server (array `$errors`) tampil sekaligus sebagai daftar.
- Flash message disimpan di session dan otomatis hilang setelah dibaca sekali oleh `tampilkan_flash()`.
- `log_aktivitas.txt` tidak pernah menyimpan password asli. File ini **tidak di-commit** karena berisi riwayat aktivitas/akun lokal dan akan dibuat otomatis oleh `catat_log()` saat aplikasi dipakai.
