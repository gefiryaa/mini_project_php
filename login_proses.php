<?php
session_start();
include_once "lib/fungsi.php";
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

// Cari pengguna berdasarkan email (prepared statement)
$query = mysqli_prepare(
    $conn,
    "SELECT id, nama, email, password FROM users WHERE email = ?"
);

mysqli_stmt_bind_param($query, "s", $email);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$user = mysqli_fetch_assoc($result);

if ($user && password_verify($password, $user["password"])) {
    session_regenerate_id(true);

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["nama"] = $user["nama"];
    $_SESSION["email"] = $user["email"];

    catat_log("Login berhasil", "Login: " . $user["nama"] . " (" . $user["email"] . ")");

    header("Location: dashboard.php");
    exit;
}

// Password asli tidak pernah dicatat ke log.
catat_log("Login gagal", "Percobaan login dengan email: " . $email);
mysqli_stmt_close($query);

set_flash("Email atau password salah.", "danger");
header("Location: login.php");
exit;
