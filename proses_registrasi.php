<?php
include_once "lib/fungsi.php";
require_once "koneksi.php";

// Tampilan pesan (hanya HTML, tidak memengaruhi logika)
function halaman_pesan(string $pesan, string $link, string $teks): string
{
    return '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
        . '<title>Informasi</title><link rel="stylesheet" href="style.css"></head>'
        . '<body class="auth"><main class="auth-card message"><p role="alert">'
        . htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") . '</p>'
        . '<a class="btn btn-block" href="' . htmlspecialchars($link, ENT_QUOTES, "UTF-8") . '">'
        . htmlspecialchars($teks, ENT_QUOTES, "UTF-8") . '</a></main></body></html>';
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: registrasi.php");
    exit;
}

$nama = trim($_POST["nama"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$konfirmasi = $_POST["konfirmasi_password"] ?? "";

// Simpan hanya nama & email (jangan pernah menyimpan password) agar tidak perlu diketik ulang.
$_SESSION["old_input"] = [
    "nama" => $nama,
    "email" => $email,
];

// Kumpulkan SELURUH kesalahan ke dalam satu array.
$errors = [];

if ($nama === "") {
    $errors[] = "Nama tidak boleh kosong.";
}

if ($email === "") {
    $errors[] = "Email tidak boleh kosong.";
}

if ($password === "") {
    $errors[] = "Password tidak boleh kosong.";
}

if ($konfirmasi === "") {
    $errors[] = "Konfirmasi password tidak boleh kosong.";
}

if ($password !== "" && strlen($password) < 8) {
    $errors[] = "Password minimal 8 karakter.";
}

if ($password !== "" && $konfirmasi !== "" && $password !== $konfirmasi) {
    $errors[] = "Konfirmasi password harus sama dengan password.";
}

// Cek email sudah terdaftar (prepared statement)
if ($email !== "") {
    $cek = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($cek, "s", $email);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);

    if (mysqli_stmt_num_rows($cek) > 0) {
        $errors[] = "Email sudah terdaftar.";
    }

    mysqli_stmt_close($cek);
}

// Jika ada kesalahan, kirim semua error sekaligus sebagai flash message.
if (count($errors) > 0) {
    foreach ($errors as $error) {
        set_flash($error, "danger");
    }

    header("Location: registrasi.php");
    exit;
}

// Hash password (tidak pernah disimpan asli)
$password_hash = password_hash($password, PASSWORD_DEFAULT);

$query = mysqli_prepare(
    $conn,
    "INSERT INTO users (nama, email, password) VALUES (?, ?, ?)"
);

mysqli_stmt_bind_param($query, "sss", $nama, $email, $password_hash);

if (mysqli_stmt_execute($query)) {
    unset($_SESSION["old_input"]);
    catat_log("Registrasi berhasil", "Pengguna baru: " . $nama . " (" . $email . ")");
    echo halaman_pesan("Registrasi berhasil!", "login.php", "Login sekarang");
} else {
    set_flash("Registrasi gagal! Silakan coba lagi.", "danger");
    header("Location: registrasi.php");
    exit;
}

mysqli_stmt_close($query);
