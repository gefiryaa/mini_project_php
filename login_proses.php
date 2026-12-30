<?php
session_start();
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

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Cari pengguna berdasarkan email
    $query = mysqli_prepare(
        $conn,
        "SELECT id, nama, email, password FROM users WHERE email = ?"
    );

    mysqli_stmt_bind_param($query, "s", $email);
    mysqli_stmt_execute($query);

    $result = mysqli_stmt_get_result($query);
    $user = mysqli_fetch_assoc($result);

    // Periksa email dan password
    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["nama"] = $user["nama"];
        $_SESSION["email"] = $user["email"];

        header("Location: dashboard.php");
        exit;

    } else {
        echo halaman_pesan("Email atau password salah.", "login.php", "Kembali ke login");
    }

    mysqli_stmt_close($query);

} else {
    header("Location: login.php");
    exit;
}
?>