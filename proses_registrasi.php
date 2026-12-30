<?php
require_once "koneksi.php";

// Tampilan pesan (hanya HTML, tidak memengaruhi logika)
function halaman_pesan($pesan, $link, $teks) {
    return '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
        . '<title>Informasi</title><link rel="stylesheet" href="style.css"></head>'
        . '<body class="auth"><main class="auth-card message"><p role="alert">' . $pesan . '</p>'
        . '<a class="btn btn-block" href="' . $link . '">' . $teks . '</a></main></body></html>';
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $konfirmasi = $_POST["konfirmasi_password"];

    // Validasi input kosong
    if (empty($nama) || empty($email) || empty($password) || empty($konfirmasi)) {
        die(halaman_pesan("Semua kolom wajib diisi!", "registrasi.php", "Kembali ke registrasi"));
    }

    // Validasi panjang password
    if (strlen($password) < 8) {
        die(halaman_pesan("Password minimal 8 karakter!", "registrasi.php", "Kembali ke registrasi"));
    }

    // Validasi konfirmasi password
    if ($password !== $konfirmasi) {
        die(halaman_pesan("Konfirmasi password tidak sama!", "registrasi.php", "Kembali ke registrasi"));
    }

    // Cek email sudah terdaftar
    $cek = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($cek, "s", $email);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);

    if (mysqli_stmt_num_rows($cek) > 0) {
        die(halaman_pesan("Email sudah terdaftar!", "registrasi.php", "Kembali ke registrasi"));
    }

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Simpan pengguna
    $query = mysqli_prepare(
        $conn,
        "INSERT INTO users (nama, email, password) VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param($query, "sss", $nama, $email, $password_hash);

    if (mysqli_stmt_execute($query)) {
        echo halaman_pesan("Registrasi berhasil!", "login.php", "Login sekarang");
    } else {
        echo halaman_pesan("Registrasi gagal!", "registrasi.php", "Coba lagi");
    }

    mysqli_stmt_close($query);
    mysqli_stmt_close($cek);

} else {
    header("Location: registrasi.php");
    exit;
}
?>